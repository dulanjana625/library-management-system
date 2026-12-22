<?php
include 'logic/index_logic.php';
include 'navbar_user.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Library Management System</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<style>

	</style>
</head>

<body>

	<div id="headerCarousel" class="carousel slide mt-3" data-bs-ride="carousel">
		<div class="carousel-inner">
			<div class="carousel-item active">
				<img src="images/img_1.jpg" class="d-block w-100" alt="Library 1">
				<div class="carousel-caption d-none d-md-block ">
					<h5>Streamline Checkouts</h5>
					<p>Handle book loans and returns effortlessly.</p>
				</div>
			</div>
			<div class="carousel-item">
				<img src="images/img_1.jpg" class="d-block w-100" alt="Library 2">
				<div class="carousel-caption d-none d-md-block">
					<h5>Track Inventory</h5>
					<p>Easily see book availability.</p>

				</div>
			</div>
			<div class="carousel-item">
				<img src="images/img_2.jpg" class="d-block w-100" alt="Library 3">
				<div class="carousel-caption d-none d-md-block">
					<h5>Events & Workshops</h5>
					<p>Join our regular events and workshops to enhance your skills and network.</p>

				</div>
			</div>
			<div class="carousel-item">
				<img src="images/img_3.jpg" class="d-block w-100" alt="Library 3">
				<div class="carousel-caption d-none d-md-block">
					<h5>Events & Workshops</h5>
					<p>Join our regular events and workshops to enhance your skills and network.</p>

				</div>
			</div>
		</div>
		<button class="carousel-control-prev" type="button" data-bs-target="#headerCarousel" data-bs-slide="prev">
			<span class="carousel-control-prev-icon"></span>
		</button>
		<button class="carousel-control-next" type="button" data-bs-target="#headerCarousel" data-bs-slide="next">
			<span class="carousel-control-next-icon"></span>
		</button>
	</div>

	<div class="container my-5">
		<h2 class="mb-4 text-primary">What's New in Our Library</h2>
		<div class="row g-4">
			<div class="col-md-3">
				<div class="card h-100 shadow-sm feature-card rounded-0">
					<img src="images/img_5.jpeg" class="card-img-top rounded-0" alt="Online Reservation">
					<div class="card-body">
						<h5 class="card-title">Online Book Reservation</h5>
						<p class="card-text">Reserve your favorite books online and pick them up at your convenience.
						</p>
					</div>
				</div>
			</div>
			<div class="col-md-3">
				<div class="card h-100 shadow-sm feature-card rounded-0">
					<img src="images/img_6.jpeg" class="card-img-top rounded-0" alt="Digital Library">
					<div class="card-body">
						<h5 class="card-title">Digital Library Access</h5>
						<p class="card-text">Access thousands of e-books and journals from anywhere, anytime.</p>
					</div>
				</div>
			</div>
			<div class="col-md-3">
				<div class="card h-100 shadow-sm feature-card rounded-0">
					<img src="images/img_7.jpg" class="card-img-top rounded-0" alt="Events & Workshops">
					<div class="card-body">
						<h5 class="card-title">Events & Workshops</h5>
						<p class="card-text">Join our regular events and workshops to enhance your skills and network.
						</p>
					</div>
				</div>
			</div>
			<div class="col-md-3">
				<div class="card h-100 shadow-sm feature-card rounded-0">
					<img src="images/img_8.jpg" class="card-img-top rounded-0" alt="Study Rooms">
					<div class="card-body">
						<h5 class="card-title">Study Rooms & Free Wi-Fi</h5>
						<p class="card-text">Book private study rooms and enjoy high-speed internet for your research
							and group work.</p>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="container my-5">
		<h2 class="mb-4 text-primary">Book Categories</h2>
		<div class="row text-center justify-content-center">
			<div class="col-md-2 col-6 mx-2 mb-4">
				<div class="d-flex flex-column justify-content-center align-items-center h-100">
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Novel</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Science</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">History</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Romance</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Adventure</div>
				</div>
			</div>
			<div class="col-md-2 col-6 mx-2 mb-4">
				<div class="d-flex flex-column justify-content-center align-items-center h-100">
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Agriculture</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Biography</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Children</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Comics</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Fantasy</div>
				</div>
			</div>
			<div class="col-md-2 col-6 mx-2 mb-4">
				<div class="d-flex flex-column justify-content-center align-items-center h-100">
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Space</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Technology</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Mystery</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Poetry</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Self-Help</div>
				</div>
			</div>
			<div class="col-md-2 col-6 mx-2 mb-4">
				<div class="d-flex flex-column justify-content-center align-items-center h-100">
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Horror</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Travel</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Health</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Business</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Cooking</div>
				</div>
			</div>
			<div class="col-md-2 col-6 mx-2 mb-4">
				<div class="d-flex flex-column justify-content-center align-items-center h-100">
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Art</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Drama</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Religion</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Politics</div>
					<div class="category-item border-top border-bottom my-2 w-100" tabindex="0">Education</div>
				</div>
			</div>
		</div>
	</div>

	<div class="parallax-section" style="
		background-image: url('images/img_2.jpg');
		min-height: 300px;
		background-attachment: fixed;
		background-position: center;
		background-repeat: no-repeat;
		background-size: cover;
		position: relative;
		margin-bottom: -80px;
	">
		<div style="background: rgba(30,60,114,0.45); min-height: 300px;">

			<div class="container h-100 d-flex align-items-center justify-content-center">
				<h3 class="display-4 text-white fw-bold text-shadow text-center w-100">Welcome to Our Library</h1>
			</div>
		</div>
	</div>

	<?php include 'footer.php'; ?>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>