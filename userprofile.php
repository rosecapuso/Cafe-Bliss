<?php
  include("./tables.php");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Candal&family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
      .MechiLogo{
        background-color: #3AAFA9;
      }
        body{
          font-family: 'Lora',serif;
          background-color: #ecf3f2;
        } 

        button{
          border:none;
        }

        li{
          list-style-type: none;
        }

        a{
          color:black;
          text-decoration:none;
        }

        a:hover{
          color: #3AAFA9;
        }

        nav{
          box-shadow: 0 3px 5px rgba(0, 0, 0, 0.5);
        }

        body .navg{
          font-size:large;

        }
        .logo{
            font-family:'Candal',serif;
            font-size: 30px;
        }
        
        .logo span{
            color: #8af1e8;
        }

        .searchbox{
            border-radius: 30px;
            width: 400px;
        }

        .profile-button{
            position:relative;
        }

        .profile-drop{
            display: none;
            text-align: left;
            z-index: 30;
            position: absolute;
            right: -11px;
            width: 135px;
            margin-top: 22px;
            padding-left: 10px;
            box-shadow: 0 5px 5px rgba(0, 0, 0, 0.5);
            font-size: large;
        }

        .profile-button:focus .profile-drop{
            display:block;
        }

        .notif-button{
            position:relative;
        }

        .notifications{
            position: absolute;
            color: black;
            width: 500px;
            right: -59px;
            margin-top: 22px;
            box-shadow: 0 5px 5px rgba(0, 0, 0, 0.5);
            display: none;
            font-size: 16px;
        }

        .onenotif:hover{
          background-color: #eae8e8;
          cursor:pointer
        }

        .onenotif hr:hover{
          background-color: #eae8e8;
        }

        .notif-button:focus .notifications{
            display: block;
        }

        .main-section{
          display: flex;
          margin-top: 70px;
        }

        .postbox{
            border-radius: 20px;
            background-color: #3AAFA9;
            box-shadow: 0 3px 5px rgba(0, 0, 0, 0.5);
        }

        .createButton{
          background-color: #3AAFA9;
          border-radius: 50px;
          box-shadow: 0 3px 5px rgba(0, 0, 0, 1);
          border: none;
          outline:#72c3fc;
          padding: 10px 20px;
          font-size: 20px;
        }

        .postmenu{
          background-color: #3AAFA9;
        }


        .profile{
          position: relative;
        }

        .postmenumenu{
          position: absolute;
          right: 15px;
          background-color: white;
          border: 2px solid darkgrey;
          color: darkgray;
          border-radius: 20px;
        }

        .postmenudrop{
            text-align: left;
            z-index: 30;
            position: absolute;
            right: -17px;
            width: 135px;
            padding: 6px;
            font-size: large;
            background-color: white;
            border-radius: 10px;
            border: 2px solid #e3dcdc;
            margin-top: 10px;
            display: none;
            color: black;
            font-size: 15px;
        }

        .postmenumenu:focus .postmenudrop{
          display: block;
        }

        .postmenudrop li{              
          padding: 6px;
          border-radius: 5px;
        }

        .postmenudrop li:hover {
          background-color: #eae8e8;
        }

        .post{
          box-shadow: 0 3px 5px rgba(0, 0, 0, 0.5);
        }

        .hidden {
            display: none;
        }

        .Userpage{
            margin-left: 460px;
        }


        .profile-section{
            position:fixed;
            width: 450px;
            height: 100vh;
            align-items: center;
            background-color: #dde9e6;
            box-shadow: 0 3px 5px rgba(0, 0, 0, 1);
            color: #1b1b1b;
        }

        
        @media screen and (max-width:1300px){
          .Userpage {
            margin: 0;
          }
          .profile-section{
            display: none;
          }
        }

        .profilepn {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-size: 20px;
        }

        .profilepn .profile-pic{
          border: 15px solid #3AAFA9;
          box-shadow: 0 4px 5px rgba(0, 0, 0, 1);
        }

        .profilepn .profile-name{
          font-size: 30px;
          font-weight: 600;
          color: #000;
        }

        .profilepn .profile-info{
          text-align: center;
          padding: 50px;
        }

        .profile-info td {
          padding-left: 40px;
        }


        .edit-profile-btn{
          background-color: #3AAFA9;
          border-radius: 15px;
          box-shadow: 0 3px 5px rgba(0, 0, 0, 0.5);
          padding: 10px;
        }
    </style>

</head>
<body>
    <!-- MechiConnect Heading -->
    <nav class="MechiLogo ps-3 pe- pt-2 pb-2 navbar navbar-dark navbar-expand-lg fixed-top"> 
    <div class="container-fluid"> 

    <!--Logo-->
          <a class="pe-4 me-3 navbar-brand logo" href="index.php">Mechi<span>Connect</span></a>  

          <!--Menubar-->
          <button class="menubar navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

          <!-- Navigation Menus -->
         <div class="collapse navbar-collapse" id="navbarSupportedContent">

         <!--Searchbox--> 
              <div class="pt-2 pb-2">
              <div class="d-flex input-group bg-light searchbox">
                <input type="text" class="expand searchbox form-control" id="searchbox" placeholder="Search.." aria-label="Recipient's username" aria-describedby="basic-addon2">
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
                            Notification will appear here<hr>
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
                <button class="profile-button nav-link" >
                    <i class="fa-regular fa-user"></i>
                    <ul class="ps-2 pt-2 pb-2 profile-drop bg-light text-dark">
                        <li><a href="#"><i class="fa-regular fa-user"></i> &nbsp; My Profile</a></li>
                        <li><a href="#"><i class="fa-solid fa-right-from-bracket"></i> &nbsp; logout</a></li>
                    </ul>
                </button></div>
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
          <div></div>
            <img src="images/user.png" class="rounded-circle profile-pic" width="240" height="240">
            <div class="profile-name p-4">Catmemer</div>
            <table class="profile-info">
            <tr>
              <td >1</td>
              <td>1B</td>
              <td>999+</td>
            </tr>
            <tr>
              <td>Posts</td>
              <td>Followers</td>
              <td>Following</td>
            </tr>
          </table>
          <a href="#" class="edit-profile-btn btn btn-info text-light m-4"><i class="fa-solid fa-address-card"></i>  Profile Info</a>
        </div>
      </div>


    <!--User's Posts Section-->
    <div class="col-8 Userpage px-3">
    <!-- Create button Section -->
        <section class="createpostbutton">
            <form class="mx-4 mt-4">
                <button id="createButton" class="createButton btn btn-info text-light"> <i class="fa-solid fa-plus"></i> Create</button>
            </form>
         </section>

    <!-- PostBox Section -->
    <form class="postbox m-3 p-3 ms-3 mt-3 hidden" id="postForm">
      <textarea placeholder="Write your new post..." class="form-control" name="new_post" id="new_post" cols="30" rows="5"></textarea>
      <div class="button-group mt-2 text-end">
        <button class="btn text-light" id="postButton">
          <i class="far fa-pen-to-square"></i> Post
        </button>
        <button class="btn text-light ms-2" id="cancelButton">
          <i class="fa-solid fa-xmark"></i> Cancel
        </button>
      </div>
    </form>

    <!-- Create post successful notification section -->
    <div id="createPostSuccess" class="m-3 alert alert-success hidden">
      New post created successfully
    </div>

    <!-- Empty post alert -->
    <div id="emptyPostAlert" class="m-3 alert alert-danger hidden" role="alert">
      Post box is empty. Please write something before posting.
    </div>

    <!-- UserPosts Section -->
    <div class="posts overflow-auto">

    <!--User's post-->
      <div class="post m-4 rounded bg-light">
        <div class="profile px-3 pt-3">
          <img src="images/user.png" class="rounded-circle" width="40" height="40">
          <span class="ms-2">Catmemer</span>
          <button class="postmenumenu">
            <i class="fa-solid fa-ellipsis"></i>
            <ul class="postmenudrop">
              <li><i class="fa-solid fa-pen-to-square"></i> &nbsp; Edit</li>
              <li><i class="fa-solid fa-trash"></i> &nbsp; Delete</li>
            </ul>
          </button>
        </div>
        <hr>
        <div class="pt-2 pb-4 px-2 userpost">
          Chippi Chippi Chappa Chappa-<br>
          (User's post appear here)
        </div>
        <div class="postmenu rounded p-2">
          <button class="btn text-light "><i class="fa-regular fa-circle-up"></i></button>
          <button class="btn text-light"><i class="fa-regular fa-circle-down"></i></button>
          <button class="btn text-light"><i class="fa-regular fa-comment"></i></button>
        </div>
      </div>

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

    createButton.addEventListener('click', function(event) {
        event.preventDefault(); // Prevent the default form submission behavior
        togglePostForm();
    });

    cancelButton.addEventListener('click', function() {
        togglePostForm();
        document.getElementById('new_post').value = '';
        emptyPostAlert.classList.add('hidden'); // Hide empty post alert if visible
    });

    postButton.addEventListener('click', function(event) {
        event.preventDefault(); // Prevent the default form submission behavior

        // Check if the post box is empty
        if (newPostTextArea.value.trim() === '') {
            // Show the empty post alert
            emptyPostAlert.classList.remove('hidden');
            return; // Exit the function if the post box is empty
        } else {
            // Hide empty post alert if visible
            emptyPostAlert.classList.add('hidden');

            // Show the create post successful notification
            createPostSuccess.classList.remove('hidden');

            // Clear the post box
            newPostTextArea.value = '';

            // Hide the notification after 3 seconds
            setTimeout(function() {
                createPostSuccess.classList.add('hidden');
                togglePostForm(); // Hide the post box and show the create button
            }, 2000);
        }
    });
  </script>
   
   
  </body>
  </html>
  
