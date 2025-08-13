<?php include 'connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>MAHADEV TOURS</title>
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="css/style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" >

</head>
<body>
	<header id="header">
		<div class="container">
    
    <div class="search">
      <form>
        <div class="location-input">
          <label>Location</label>
          <input type="text" placeholder="Where are you going" >
        </div>
        <div>
          <label>DATE</label>
          <input type="text" placeholder="Add Date" >
        </div>
        
        <button type="submit"><img src="picture/search.png"> </button>
      </form>
    </div>
  </div>


        <div class="banner-text">
    	<h1>MAHADEV TOURS</h1>
    </div>
	</header>
<div id="sideNav">
	<nav>
		<ul>
			 <li><a href="home.php" class=""><i class="fa-solid fa-house"></i>Home</a> </li>
      <li><a href="destination.php"><i class="fa-solid fa-location-dot"></i>Destination</a> </li>
      <li><a href="package.php"><i class="fa-solid fa-truck-fast"></i>Package</a> </li>
      <li><a href="">Contact us</a> </li>
		</ul>
	</nav>
</div>
<div id="menubtn">
	<img src="picture/menu.webp" id="menu">
</div>
  
  <section id="select">
  	<div class="title-text">
  		<h2>SELECT YOUR TEMPLE</h2>
  		<p>Why Chooses You</p>
  	</div>
  	<div class="row">
<?php 
    $sql = "SELECT * FROM destination ";

    if($result12 = mysqli_query($conn, $sql)){

        if(mysqli_num_rows($result12) > 0){
          while($row = mysqli_fetch_array($result12)){ 
?>
<div class="col-md-4">
  <div class="image-container">
  <img src="admin_tour/<?php echo $row['desti_image'] ?>"></div>
  <div class="overlay"> </div>
  <div class="service">
  	<h3><?php echo $row['desti_name'] ?></h3>
  </div>

 
  </div>

  <?php }}} ?>
  <div class="visit">
  <a class="btn" href="destination.php"> VISIT MORE</a>
  </div>
</div>
  </section>

<section id="comment">
	<div class="title-text">
  		<h2>REVIEW</h2>
  		<p>What Client Says</p>
  	</div>
  	<div class="row">
  		<div class="col">
  			<i class="fa-regular fa-comment"></i>
  <i class="fa-regular fa-comment"></i>
  <h4>SURYA</h4>
<p>Mahadev Tours staff is very good and honest
Overall experience is good.Cab driver is good and friendly .sarah tour co ordinator is also good 
We enjoyed our tour.  </p> 
  		</div>;
  		<div class="col">
  			<i class="fa-regular fa-comment"></i>
  <i class="fa-regular fa-comment"></i>
  <h4>VIJAY</h4>
<p>Mahadev Tours staff is very good and honest
Overall experience is good.Cab driver is good and friendly .sarah tour co ordinator is also good 
We enjoyed our tour.  </p> 
  		</div>;
  		<div class="col">
  			<i class="fa-regular fa-comment"></i>
  <i class="fa-regular fa-comment"></i>
  <h4>GAYATHIRI</h4>
<p>Mahadev Tours staff is very good and honest
Overall experience is good.Cab driver is good and friendly .sarah tour co ordinator is also good 
We enjoyed our tour.  </p> 
  		</div>
  	</div>
</section>

<section id="footer">
	<div class="title-text">
  		<h2>Contact Us</h2>
  		<p>Visit Travel</p>
  	</div>
  	<div class="row">
  		
    <div class="col">
    <img class="imag" src="picture/logo.jfif">
    <h1 style="font-size: 18px; color: red;">MAHADEV TOURS</h1>
      </div>
  <div class="col">
    <h5>ADDRESS</h5>
    <ul>
      <li>
        NO18, 2nd floor,<br>Ranganathan Street,<br>Radha Nagar,Chrompt,<br> Chennai-600044      </li>
    </ul>
    
  </div>
  <div class="col">
    <h5>EMAIL</h5>
    <ul>
      <li>mahadevtoursin@gmail.com</li>
      
    </ul>
  </div>
  <div class="col">
    <h5>CONTACT US</h5>
    <ul>

    </ul>
  </div>
  <div class="social-icons">
	  <i class="fa-brands fa-facebook"></i> 
      <i class="fa-brands fa-twitter"></i>
      <i class="fa-brands fa-instagram"></i>
      <i class="fa-brands fa-linkedin"></i>
</div>
  
  <hr>
  <div>
    <p class="copy">Copyright 2023 All Right Reserved By MAHADEV TOURS </p>
  </div>
</div>

  
</section>























<script >
	var menubtn =document.getElementById('menubtn')

	var sideNav =document.getElementById('sideNav')

	var menu =document.getElementById('menu')
	sideNav.style.right = "-550px"
	menubtn.onclick =function() {
		if (sideNav.style.right == "-550px") {
			sideNav.style.right = "0";
		}
		else{
			sideNav.style.right ="-550px";
		}
	} 
</script>
<script src="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>