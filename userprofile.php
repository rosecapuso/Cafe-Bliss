<?php
include ('php/Conn.php');
include ('php/create-comment.php');
include ('php/create-post.php');

if (!isset($_SESSION['user_id'])) {
  header("Location: intro.php");
  exit;
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM user WHERE user_id='$user_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  $profile = $row['profile'];
} else {
  // Handle the case where the user does not exist
  echo "User not found.";
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Candal&family=Lora:ital,wght@0,400..700;1,400..700&display=swap"
    rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="/styles/profile.css">
</head>

<body>
  <!-- MechiConnect Heading -->
  <nav class="MechiLogo ps-3 pe- pt-2 pb-2 navbar navbar-dark navbar-expand-lg fixed-top">
    <div class="container-fluid">

      <!--Logo-->
      <a class="pe-4 me-3 navbar-brand logo" href="index.php">Mechi<span>Connect</span></a>

      <!--Menubar-->
      <button class="menubar navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Navigation Menus -->
      <div class="collapse navbar-collapse" id="navbarSupportedContent">

        <!--Searchbox-->
        <div class="pt-2 pb-2">
          <div class="d-flex input-group bg-light searchbox">
            <input type="text" class="expand searchbox form-control" id="searchbox" placeholder="Search.."
              aria-label="Recipient's username" aria-describedby="basic-addon2">
            <div class="input-group-append">
              <button class="ms-2 btn btn-light rounded-circle" type="button">
                <i class="fa-solid fa-magnifying-glass"></i>
              </button>
            </div>
          </div>
        </div>

        <ul class="navg navbar-nav ms-auto mb-2 mb-lg-0">

          <!--home-->
          <li class="nav-item me-3">
            <a class="nav-link active" aria-current="page" href="index.php">Home</a>
          </li>

          <!--Notification-->
          <li class="notifmenu nav-item me-3" id="notifmenu">
            <button class="notif-button nav-link">
              <i class="fa-regular fa-bell"></i>
              <div class="notifications bg-light">
                <div class="onenotif pt-3" id="onenotif">
                  Notification will appear here
                  <hr>
                </div>
                <div class="More mb-3">
                  <a href="#">
                    More <i class="fa-solid fa-caret-down"></i>
                  </a>
                </div>
              </div>
            </button>
          </li>

          <!--Profile-->
          <li class="profilemenu nav-item" id="profilemenu">
            <button class="profile-button nav-link">
              <i class="fa-regular fa-user"></i>
              <ul class="ps-2 pt-2 pb-2 profile-drop bg-light text-dark">
                <li onclick="window.location = '/userprofile.php'"><i class="fa-regular fa-user"></i> &nbsp; My Profile
                </li>
                <li onclick="window.location = '/logout.php'"><i class="fa-solid fa-right-from-bracket"></i> <span
                    href="/logout.php">&nbsp; Logout</span></li>
              </ul>
            </button>
      </div>
      </li>

      </ul>
    </div>
    </div>
  </nav>

  <!--Main Section (Create Post and News Section) -->
  <section class="main-section">

    <!-- Profile Section -->
    <div class="col-4 p-5 profile-section">
      <div class="profilepn">
        <img src="<?php echo $row['profile'] ?>" class="rounded-circle profile-pic" width="240" height="240">
        <div class="profile-name p-4"> <?php echo $_SESSION["username"]; ?> </div>
        <table class="profile-info">
          <tr>
            <td>1</td>
            <td>1B</td>
            <td>999+</td>
          </tr>
          <tr>
            <td>Posts</td>
            <td>Followers</td>
            <td>Following</td>
          </tr>
        </table>
        <a href="profileinfo.php" class="edit-profile-btn btn btn-info text-light m-4"><i
            class="fa-solid fa-address-card"></i> Profile Info</a>
      </div>
    </div>


    <!--User's Posts Section-->
    <div class="col-8 Userpage px-3">
      <!-- Create button Section -->
      <section class="createpostbutton">
        <form class="m-4">
          <button id="createButton" class="createButton btn btn-info text-light"> <i class="fa-solid fa-plus"></i>
            Create</button>
        </form>
      </section>

      <!-- PostBox Section -->
      <form class="postbox m-3 p-3 ms-3 mt-3 hidden" method="post" action="?redirect_url=userprofile.php" id="postForm">
        <textarea placeholder="Write your new post..." class="form-control" name="new_post" id="new_post" cols="30"
          rows="5"></textarea>
        <div class="button-group mt-2 text-end">
          <span class="btn text-light" id="checkanonymous">
            <input class="form-check-input" type="checkbox" name="isanonymous" id="isanonymous" value="1">
            <label class="form-check-label" for="isanonymous">Post Anonymously</label>
          </span>
          <span class="btn text-light" id="postButton">
            <i class="far fa-pen-to-square"></i>
            <input type="submit" name="create" class="btn text-light" id="postButton" value="Post">
          </span>

          <button class="btn text-light ms-2" id="cancelButton">
            <i class="fa-solid fa-xmark"></i> Cancel
          </button>
        </div>
      </form>


      <!-- Create post successful notification section -->
      <!-- <div id="createPostSuccess" class="m-3 alert alert-success hidden">
        New post created successfully
      </div> -->

      <!-- Empty post alert -->
      <!-- <div id="emptyPostAlert" class="m-3 alert alert-danger hidden" role="alert">
        Post box is empty. Please write something before posting.
      </div> -->

      <!-- UserPosts Section -->
      <div class="posts overflow-auto">

        <!--User's post-->

        <?php
        $user_id = $_SESSION['user_id'];
        $sql = "SELECT * FROM post INNER JOIN user ON post.user_id = user.user_id WHERE user.user_id = '$user_id' ORDER
        BY post_id DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo '<div class="post m-3 rounded bg-light" data-post-id="' . $row['post_id'] . '">';
            echo '<div class="profile px-3 pt-3">';
            echo '<img src="' . htmlspecialchars($row['profile']) . '" class="rounded-circle" width="40" height="40">';
            echo '<span class="ms-2 font-monospace">' . htmlspecialchars($row['username']) . '</span>';
            echo '<span class="text-secondary ms-4" style="font-size:12px;">' . date("F j, Y, g:i a", strtotime($row['post_date'])) . '</span>';

            // Check if the post was made anonymously
            if ($row['isanonymous'] == 1) {
              echo '<span class="text-secondary ms-4" style="font-size:12px;"> Posted Anonymously</span>';
            }

            if ($_SESSION["user_id"] == $row['user_id']) {
              echo '<button class="postmenumenu">';
              echo '<i class="fa-solid fa-ellipsis"></i>';
              echo '<ul class="postmenudrop">';
              echo '<li onclick="editPost(' . $row['post_id'] . ', \'' . htmlspecialchars($row['post_content']) . '\', ' . $row['isanonymous'] . ')"><i class="fa-solid fa-pen-to-square"></i> &nbsp; <span>Edit</span></li>';
              echo '<li onclick="deletePost(' . $row['post_id'] . ')"><i class="fa-solid fa-trash"></i> &nbsp; Delete</li>';
              echo '</ul>';
              echo '</button>';
            }
            echo '</div>';
            echo '<hr>';
            echo '<div class="pt-2 pb-4 px-2 userpost" id="postContent_' . $row['post_id'] . '">';
            echo htmlspecialchars($row['post_content']); // Output post content
            echo '</div>';
            echo '<div class="postmenu rounded p-2">';
            echo '<button onclick="upvote(' . $row['post_id'] . ')" class="btn px-3 text-light border border-white rounded-pill"> <span id="up' . $row['post_id'] . '">' . $row["post_up_votes"] . '</span> <i class="ms-2 fa-lg fa-regular fa-circle-up"></i></button>';
            echo '<button onclick="downvote(' . $row['post_id'] . ')" class="ms-2 btn px-3 text-light border border-white rounded-pill"><span id="down' . $row['post_id'] . '">' . $row["post_down_votes"] . '</span><i class="ms-2 fa-regular fa-circle-down"></i></button>';
            echo '<button id="commentbutton-' . $row['post_id'] . '" class="btn ms-2 text-light comment-button" data-post-id="' . $row['post_id'] . '"><i class="fa-regular fa-comment"></i></button>';
            echo '</div>';
            echo '<div id="comments-' . $row['post_id'] . '" class="comments rounded p-2 hidden">';
            // Fetch and display comments for the post
            $postId = $row['post_id']; // Define $postId here
            $commentSql = "SELECT comment.comment_content, user.username, user.profile FROM comment INNER JOIN user ON comment.user_id = user.user_id WHERE comment.post_id = $postId ORDER BY comment.comment_id DESC";
            $commentResult = $conn->query($commentSql);
            if ($commentResult->num_rows > 0) {
              while ($commentRow = $commentResult->fetch_assoc()) {
                $profileImage = $commentRow['profile'] ? htmlspecialchars($commentRow['profile']) : 'images/user.png';
                echo '<div class="usercomment ms-2 my-1">';
                echo '<img src="' . $profileImage . '" class="rounded-circle" width="40" height="40">';
                echo '<span class="ms-2 font-monospace"><strong>' . htmlspecialchars($commentRow['username']) . ':</strong> ';
                echo htmlspecialchars($commentRow['comment_content']);
                echo '</span>';
                echo '</div>';
                echo '<hr>';
              }
            } else {
              echo '<div class="usercomment ms-2 my-1">';
              echo 'No comments yet.';
              echo '</div>';
              echo '<hr>';
            }
            echo '<div class="usercomment ms-2 my-1 d-flex align-items-center">';
            echo '<img src="' . htmlspecialchars($profile) . '" class="rounded-circle" width="40" height="40">';
            echo '<input type="hidden" name="post_id" value="' . $row['post_id'] . '">';
            echo '<form method="POST" action="/php/create-comment.php?redirect_url=/userprofile.php" class="d-flex align-items-center ms-2" style="flex-grow: 1;">';
            echo '<input type="hidden" name="post_id" value="' . $row['post_id'] . '">';
            echo '<input type="text" class="form-control me-2" name="new_comment" style="flex-grow: 1;" placeholder="Write comment..." />';
            echo '<div class="button-group mt-1 text-end">';
            echo '<button type="submit" class="btn btn-info btn-sm text-light" name="createcomment">Comment</button>';
            echo '</div>';
            echo '</form>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
          }
        }
        ?>


      </div>

    </div>
  </section>


  <!-- cev <br> brnfr <br> rfrk <br> brjfr <br>rkbfe <br> rbfjr <br> rbf <br> rbfr <br> rjfkr <br> rfkr rhfr <br> rhifr <br> brfjr <br> rbjkfhr <br> uefigsf <br> fbesf <br> rbf <br> -->
  <script>
    const createButton = document.getElementById('createButton');
    const postForm = document.getElementById('postForm');
    const cancelButton = document.getElementById('cancelButton');
    const postButton = document.getElementById('postButton');
    const newPostTextArea = document.getElementById('new_post');
    const createPostSuccess = document.getElementById('createPostSuccess');
    const emptyPostAlert = document.getElementById('emptyPostAlert');

    function togglePostForm() {
      postForm.classList.toggle('hidden');
      createButton.classList.toggle('hidden');
    }

    createButton.addEventListener('click', function (event) {
      event.preventDefault(); // Prevent the default form submission behavior
      togglePostForm();
    });

    document.addEventListener('DOMContentLoaded', function () {
      const commentButtons = document.querySelectorAll('.comment-button');

      commentButtons.forEach(button => {
        button.addEventListener('click', function (event) {
          event.preventDefault();
          const postId = this.getAttribute('data-post-id');
          const commentsSection = document.getElementById('comments-' + postId);
          commentsSection.classList.toggle('hidden');
        });
      });
    });

    function upvote(postId) {
      fetch(`/php/upvote_api.php?post_id=${postId}`, {
        method: "POST"
      }).then((res) => {
        let element = document.getElementById(`up${postId}`);
        element.innerHTML = 1 + parseInt(element.innerHTML);
      }).catch(error => {
        alert("Failed to upvote");
      });
    }


    function downvote(postId) {
      fetch(`/php/downvote_api.php?post_id=${postId}`, {
        method: "POST"
      }).then((res) => {
        let element = document.getElementById(`down${postId}`);
        element.innerHTML = parseInt(element.innerHTML) - 1;
      }).catch(error => {
        alert("Failed to upvote");
      });
    }

    function deletePost(postId) {
      fetch(`/php/deletepost.php?post_id=${postId}`, {
        method: "POST"
      }).then((res) => {
        window.location.reload();
      }).catch(error => {
        alert("Failed to Delete");
      });
    }


    // Check if the anonymous checkbox is checked or not
    document.getElementById("checkanonymous").addEventListener("click", function () {
      const checkBox = document.getElementById("isanonymous");
      if (checkBox.checked == true) {
        checkBox.value = 1;
      } else {
        checkBox.value = 0;
      }
    });

    document.addEventListener("DOMContentLoaded", function () {
      const createButton = document.getElementById("createButton");
      const postForm = document.getElementById("postForm");
      const cancelButton = document.getElementById("cancelButton");

      createButton.addEventListener("click", function (event) {
        event.preventDefault();
        postForm.classList.remove("hidden");
      });

      cancelButton.addEventListener("click", function (event) {
        event.preventDefault();
        postForm.classList.add("hidden");
      });
    });

    function editPost(postId, default_content, isAnonymous) {
      // Hide the current post content and show the edit form
      let postElement = document.getElementById(`postContent_${postId}`);
      postElement.innerHTML = `
        <div class="edit-form m-2">
            <textarea class="form-control" id="editedContent_${postId}">${default_content}</textarea>
            <input type="hidden" id="isAnonymous_${postId}" value="${isAnonymous}">
            <div class="button-group mt-2 text-end">
                <button type="button" class="cancel-button btn btn-info btn-sm text-light" onclick="cancelEdit(${postId}, '${default_content}')">Cancel</button>
                <button type="button" class="save-button btn btn-info btn-sm text-light" onclick="saveEdit(${postId})">Save</button>
            </div>
        </div>
    `;
    }

    function saveEdit(postId) {
      // Save the edited content
      let editedContent = document.getElementById(`editedContent_${postId}`).value;
      let isAnonymous = document.getElementById(`isAnonymous_${postId}`).value;

      fetch(`/php/post_update_api.php?post_id=${postId}`, {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `new_content=${encodeURIComponent(editedContent)}&isanonymous=${isAnonymous}`
      }).then((res) => {
        window.location.reload(); // Reload the page to reflect changes
      }).catch(error => {
        console.error("Error saving edit:", error);
        alert("Failed to save edit");
      });
    }

    function cancelEdit(postId, default_content) {
      let postElement = document.getElementById(`postContent_${postId}`);
      postElement.innerHTML = default_content;
    }
  </script>
  </script>


</body>

</html>