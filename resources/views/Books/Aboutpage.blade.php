<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About | Library System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
   .hover-text {
      color: black;
      font-size: 40px;
      transition: color 0.3s, transform 0.3s; /* Smooth transition */
      cursor: pointer;
    }

    /* Hover effect */
    .hover-text:hover {
      color: rgb(177, 24, 177);
      transform: scale(1.1); /* Slightly bigger on hover */
    }
      h1 {
      position: relative;
      color: black;
      cursor: pointer;
      display: inline-block; /* Needed for underline animation */
    }

    /* Create underline using ::after */
    h1::after {
      content: '';
      position: absolute;
      width: 0;
      height: 3px; /* Thickness of the line */
      left: 0;
      bottom: -5px; /* Distance from text */
      background-color: rgb(0, 0, 0);
      transition: width 0.3s;
    }

    /* On hover, expand the line */
    h1:hover::after {
      width: 100%;
    }
    /* Image scale */
     /* Add hover scale effect */
  .hover-scale {
    transition: transform 0.3s ease; /* Smooth animation */
  }

  .hover-scale:hover {
    transform: scale(1.05); /* Slightly enlarge on hover */
  }
  </style>
</head>
</style>
<body class="bg-light">

  <div class="text-center mt-5"><h1 class="hover-text">About Our Library System</h1></div>

  <div class="container py-5">
    <div class="row align-items-center">
      <div class="col-md-6">
        <h5>
          Welcome to the <strong>Library Books Management System</strong>! 
          This simple system helps you manage books, track borrowing, and organize library resources easily.
        </h5>
        <p>
          It is designed for students, teachers, and librarians to provide a convenient and user-friendly library experience.
        </p>
      </div>
      <div class="col-md-6 text-center">
        <img src="https://i.pinimg.com/1200x/96/6e/79/966e7933bca7acd511ca4c51859525aa.jpg" 
              class="img-fluid rounded shadow hover-scale" 
              style="width: 550px; height: 300px;"alt="Library Image">
      </div>
    </div>
  </div>

 <div class="container py-5">
  <div class="row align-items-center">
    <!-- Image on the left -->
    <div class="col-md-6 text-center">
      <img src="https://i.pinimg.com/736x/72/d0/84/72d0840fadc2685c737e00f347386f6f.jpg" 
           class="img-fluid rounded shadow hover-scale" alt="Library Image" style="width: 550px; height: 300px;">
    </div>

    <!-- Text on the right -->
    <div class="col-md-6">
      <!-- <h1>About Our Library System</h1> -->
      <p>
        Welcome to the <strong>Library Books Management System</strong>! 
        This simple system helps you manage books, track borrowing, and organize library resources easily.
      </p>
      <p>
        It is designed for students, teachers, and librarians to provide a convenient and user-friendly library experience.
      </p>
    </div>
  </div>
</div>

  
  
  
  <footer class="bg-dark text-white text-center py-3">
    &copy; 2025 Library System. All rights reserved.
  </footer>

</body>
</html>
