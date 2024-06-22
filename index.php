<?php
include ('php/Conn.php');
include ('php/create-comment.php');
include ('php/create-post.php');

if (!isset($_SESSION['user_id'])) {
  header("Location:intro.php");
  exit;
}

$user_id = $_SESSION['user_id'];
$sql= "SELECT * FROM user where user_id='$user_id' LIMIT 1";
$result = $conn->query($sql);

$profile = $result->fetch_assoc()['profile'];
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
  <link rel="stylesheet" href="/styles/home.css">

</head>

<body>
  <!-- MechiConnect Heading -->
  <nav class="MechiLogo ps-3 pe- pt-2 pb-2 navbar navbar-dark navbar-expand-lg fixed-top">
    <div class="container-fluid">

      <!--Logo-->
      <a class="pe-4 me-3 navbar-brand logo" href="/">Mechi<span>Connect</span></a>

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
          <!-- <li><a href="logout.php">logout</a></li> -->
          <!--home-->
          <li class="nav-item me-3">
            <a class="nav-link active" aria-current="page" href="#">Home</a>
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
                <li><a href="userprofile.php"><i class="fa-regular fa-user"></i> &nbsp; My Profile</a></li>
                <li><i class="fa-solid fa-right-from-bracket"></i> <a href="logout.php">&nbsp; Logout</a></li>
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

    <!--CreatePost Section-->
    <div class="col-8">

      <!-- Create button Section -->
      <section class="createpostbutton">
        <form class="m-4">
          <button id="createButton" class="createButton btn btn-info text-light"> <i class="fa-solid fa-plus"></i>
            Create</button>
        </form>
      </section>

      <!-- PostBox Section -->
      <form class="postbox m-3 p-3 ms-3 mt-3 hidden" method="post" action="#" id="postForm">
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
      <!-- <div id="createPostSuccess" class="m-3 alert alert-success hidden"> -->
      <!-- New post created successfully -->
      <!-- </div> -->

      <!-- Empty post alert -->
      <!-- <div id="emptyPostAlert" class="m-3 alert alert-danger hidden" role="alert"> -->
      <!-- Post box is empty. Please write something before posting. -->
      <!-- </div> -->

      <!-- UserPosts Section -->
      <div class="posts">

        <!--User's post-->

        <?php
        $sql = "SELECT * FROM post INNER JOIN user ON post.user_id=user.user_id ORDER BY post_id DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            $postId = $row['post_id'];
            echo '<div class="post m-3 rounded bg-light" data-post-id="' . $postId . '">';
            echo '<div class="profile px-3 pt-3">';

            // Determine profile picture based on isanonymous flag
            $profileImage = $row['isanonymous'] == 1 ? 'images/user.png' : $row['profile'];

            echo '<img src="' . $profileImage . '" class="rounded-circle" width="40" height="40">';

            // Display "Anonymous" if isanonymous is 1, otherwise display the username
            $displayUsername = $row['isanonymous'] == 1 ? 'Anonymous' : $row['username'];

            echo '<span class="ms-2 font-monospace">' . $displayUsername . '</span>';
            echo '<span class="text-secondary ms-4" style="font-size:12px;">' . date("F j, Y, g:i a", strtotime($row['post_date'])) . '</span>';

            if ($_SESSION["user_id"] == $row['user_id']) {
              echo '<button class="postmenumenu">';
              echo '<i class="fa-solid fa-ellipsis"></i>';
              echo '<ul class="postmenudrop">';
              echo '<li onclick="editPost(' . $postId . ', \'' . htmlspecialchars($row['post_content']) . '\')"><i class="fa-solid fa-pen-to-square"></i> &nbsp; <span>Edit</span></li>';
              echo '<li onclick="deletePost(' . $postId . ')"><i class="fa-solid fa-trash"></i><a href="#" target="_self"> &nbsp; Delete</a></li>';
              echo '</ul>';
              echo '</button>';
            }
            echo '</div>';
            echo '<hr>';
            echo '<div class="pt-2 pb-4 px-2 userpost" id="postContent_' . $postId . '">';
            echo htmlspecialchars($row['post_content']); // Output post content
            echo '</div>';
            echo '<div class="postmenu rounded p-2">';
            echo '<button onclick="upvote(' . $postId . ')" class="btn px-3 text-light border border-white rounded-pill"> <span id="up' . $postId . '">' . $row["post_up_votes"] . '</span> <i class="ms-2 fa-lg fa-regular fa-circle-up"></i></button>';
            echo '<button onclick="downvote(' . $postId . ')" class="ms-2 btn px-3 text-light border border-white rounded-pill"><span id="down' . $postId . '">' . $row["post_down_votes"] . '</span><i class="ms-2 fa-regular fa-circle-down"></i></button>';
            echo '<button id="commentbutton-' . $postId . '" class="btn ms-2 text-light comment-button" data-post-id="' . $postId . '"><i class="fa-regular fa-comment"></i></button>';
            echo '</div>';
            echo '<div id="comments-' . $postId . '" class="comments rounded p-2 hidden">';
            // Fetch and display comments for the post
            $commentSql = "SELECT comment.comment_content, user.username, user.profile 
               FROM comment 
               INNER JOIN user ON comment.user_id = user.user_id 
               WHERE comment.post_id = $postId 
               ORDER BY comment.comment_id DESC";
            $commentResult = $conn->query($commentSql);

            if ($commentResult->num_rows > 0) {
              while ($commentRow = $commentResult->fetch_assoc()) {
                $profileImage = $commentRow['profile'] ? $commentRow['profile'] : 'images/user.png';
                echo '<div class="usercomment ms-2 my-1">';
                echo '<img src="' . htmlspecialchars($profileImage) . '" class="rounded-circle" width="40" height="40">';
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
            echo '<img src="'.$profile.'" class="rounded-circle" width="40" height="40">';
            echo '<input type="hidden" name="post_id" value="'.$row['post_id'].'">';
            echo '<form method="POST" action="/php/create-comment.php?redirect_url=/index.php" class="d-flex align-items-center ms-2" style="flex-grow: 1;">';
            echo '<input type="hidden" name="post_id" value="'.$row['post_id'].'">';
            echo '<input type="text" class="form-control me-2" name="new_comment" style="flex-grow: 1;" placeholder="Write comment..." />';
            echo '<div class="button-group mt-1 text-end">';
            echo '<button type="submit" class="btn btn-info btn-sm text-light" name="createcomment">Comment</button>';
            echo '</div>';
            echo '</form>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
          }
        } else{
          echo '<div class="m-3 alert alert-info">No posts available.</div>';
        }
        ?>



        <!-- Other user posts -->
        <!-- <div class="post m-3 rounded bg-light">
          <div class="profile px-3 pt-3">
            <img src="images/user.png" class="rounded-circle" width="40" height="40">
            <span class="ms-2">
              Catdon
            </span>
            <button class="postmenumenu">
              <i class="fa-solid fa-ellipsis"></i>
              <ul class="postmenudrop">
                <li><i class="fa-solid fa-bookmark"></i> &nbsp; Save</li>
                <li><i class="fa-solid fa-eye-slash"></i> &nbsp; Hide</li>
                <li><i class="fa-regular fa-flag"></i> &nbsp; Report</li>
              </ul>
            </button>
          </div>
          <hr>
          <div class="pt-2 pb-4 px-2 userpost">

            Chippi Chippi Chappa Chappa-<br>
            (Other user post appear here)
          </div>
          <div class="postmenu rounded p-2">
            <button class="btn text-light"><i class="fa-regular fa-circle-up"></i></button>
            <button class="btn text-light"><i class="fa-regular fa-circle-down"></i></button>
            <button id="commentbutton" class="btn text-light">Comment</button>
          </div> -->

        <!-- Comment Section -->
        <!-- <div class="comments rounded p-2 hidden"> -->

        <!-- Comment by user -->
        <!-- <div class="usercomment ms-2 my-1">
              <img src="images/user.png" class="rounded-circle" width="40" height="40">
              <span class="ms-2 font-monospace">
                Catperson
                <div class="comment ms-5 me-2">
                  Comments will appear here
                </div>
              </span>
            </div>
            <hr>
            <div class="usercomment ms-2 my-1">
              <img src="images/user.png" class="rounded-circle" width="40" height="40">
              <input type="text" class="ms-2 me-2" style="width: 860px;" placeholder="Write comment..." />
              <div class="button-group mt-1 me-2 text-end">
                <button type="button" class="cancel-button btn btn-info btn-sm text-light"> Comment</button>
              </div>
            </div>
          </div>
        </div> -->

      </div>
    </div>

    <!-- Events Section -->
    <div class="col-4 newsection">
      <div class="Newsbar rounded text-light p-1 ms-4 me-4 mt-4">Events</div>
      <div class="News p-3 ms-4 me-4 ">
        <div class="oneNews bg-light border rounded p-2">
          <a href="#" class="more">
            <img src="images/news.png" width="350" /> <br>Tej will buy Mechi Campus
          </a>
        </div>
        <div class="More pt-2">
          <a href="#">
            More <i class="fa-solid fa-caret-down"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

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
      }).then(res => res.text()).then((res) => {
        console.log(res);
        window.location.reload();
      }).catch(error => {
        alert("Failed to Delete");
      });
    }


    function editPost(postId, default_content) {
      // Hide the current post content and show the edit form
      let postElement = document.getElementById(`postContent_${postId}`);
      postElement.innerHTML = `
            <div class="edit-form m-2">
                <textarea class="form-control" id="editedContent_${postId}">${default_content}</textarea>
                <div class="button-group mt-2 text-end">
                    <button type="button" class="cancel-button btn btn-info btn-sm text-light" onclick="cancelEdit(${postId}, '${default_content}')">Cancel</button>
                    <button type="button" class="save-button btn btn-info btn-sm text-light" onclick="saveEdit(${postId})">Save</button>
                </div>
            </div>
        `;
    }

    function cancelEdit(postId, default_content) {
      // Cancel editing and revert back to the original post content
      let postElement = document.getElementById(`postContent_${postId}`);
      postElement.innerHTML = default_content;
    }

    function saveEdit(postId) {
      // Save the edited content
      let editedContent = document.getElementById(`editedContent_${postId}`).value;

      fetch(`/php/post_update_api.php?post_id=${postId}`, {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `new_content=${encodeURIComponent(editedContent)}`
      }).then((res) => {
        window.location.reload(); // Reload the page to reflect changes
      }).catch(error => {
        console.error("Error saving edit:", error);
        alert("Failed to save edit");
      });
    }



    // cancelButton.addEventListener('click', function () {
    // togglePostForm();
    // document.getElementById('new_post').value = '';
    // emptyPostAlert.classList.add('hidden'); // Hide empty post alert if visible
    // });

    // postButton.addEventListener('click', function (event) {
    // event.preventDefault(); // Prevent the default form submission behavior

    // Check if the post box is empty
    //if (newPostTextArea.value.trim() === '') {
    // Show the empty post alert
    //  emptyPostAlert.classList.remove('hidden');
    //  return; // Exit the function if the post box is empty
    //} else {
    // Hide empty post alert if visible
    //  emptyPostAlert.classList.add('hidden');

    // Show the create post successful notification
    //  createPostSuccess.classList.remove('hidden');

    // Clear the post box
    //  newPostTextArea.value = '';

    // Hide the notification after 3 seconds
    // setTimeout(function () {
    // createPostSuccess.classList.add('hidden');
    // togglePostForm(); // Hide the post box and show the create button
    // }, 2000);
    // }
    // });
  </script>

  <!-- cev <br> brnfr <br> rfrk <br> brjfr <br>rkbfe <br> rbfjr <br> rbf <br> rbfr <br> rjfkr <br> rfkr rhfr <br> rhifr <br> brfjr <br> rbjkfhr <br> -->
</body>

</html>
