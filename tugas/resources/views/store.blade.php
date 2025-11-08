<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
	<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Poppins:wght@400;500;600;700&display=swap');

* {
	margin: 0;
	padding: 0;
	box-sizing: border-box;
}

a {
	text-decoration: none;
}

li {
	list-style: none;
}
:root {
	--poppins: 'Poppins', sans-serif;
	--lato: 'Lato', sans-serif;

	--light: #F9F9F9;
	--blue: #3C91E6;
	--light-blue: #CFE8FF;
	--grey: #eee;
	--dark-grey: #AAAAAA;
	--dark: #342E37;
	--red: #DB504A;
	--yellow: #FFCE26;
	--light-yellow: #FFF2C6;
	--orange: #FD7238;
	--light-orange: #FFE0D3;
}

html {
	overflow-x: hidden;
}

body.dark {
	--light: #0C0C1E;
	--grey: #060714;
	--dark: #FBFBFB;
}

body {
	background: var(--grey);
	overflow-x: hidden;
	
}
/* SIDEBAR */
#sidebar {
	position: fixed;
	top: 0;
	left: 0;
	width: 280px;
	height: 100%;
	background: var(--light);
	z-index: 2000;
	font-family: var(--lato);
	transition: .3s ease;
	overflow-x: hidden;
	scrollbar-width: none;
}
#sidebar::--webkit-scrollbar {
	display: none;
}
#sidebar.hide {
	width: 60px;
}
#sidebar .brand {
	font-size: 24px;
	font-weight: 700;
	height: 56px;
	display: flex;
	align-items: center;
	color: var(--blue);
	position: sticky;
	top: 0;
	left: 0;
	background: var(--light);
	z-index: 500;
	padding-bottom: 20px;
	box-sizing: content-box;
}
#sidebar .brand .bx {
	min-width: 60px;
	display: flex;
	justify-content: center;
}
#sidebar .side-menu {
	width: 100%;
	margin-top: 48px;
}
#sidebar .side-menu li {
	height: 48px;
	background: transparent;
	margin-left: 6px;
	border-radius: 48px 0 0 48px;
	padding: 4px;
}
#sidebar .side-menu li.active {
	background: var(--grey);
	position: relative;
}
#sidebar .side-menu li.active::before {
	content: '';
	position: absolute;
	width: 40px;
	height: 40px;
	border-radius: 50%;
	top: -40px;
	right: 0;
	box-shadow: 20px 20px 0 var(--grey);
	z-index: -1;
}
#sidebar .side-menu li.active::after {
	content: '';
	position: absolute;
	width: 40px;
	height: 40px;
	border-radius: 50%;
	bottom: -40px;
	right: 0;
	box-shadow: 20px -20px 0 var(--grey);
	z-index: -1;
}
#sidebar .side-menu li a {
	width: 100%;
	height: 100%;
	background: var(--light);
	display: flex;
	align-items: center;
	border-radius: 48px;
	font-size: 16px;
	color: var(--dark);
	white-space: nowrap;
	overflow-x: hidden;
}
#sidebar .side-menu.top li.active a {
	color: var(--blue);
}
#sidebar.hide .side-menu li a {
	width: calc(48px - (4px * 2));
	transition: width .3s ease;
}
#sidebar .side-menu li a.logout {
	color: var(--red);
}
#sidebar .side-menu.top li a:hover {
	color: var(--blue);
}
#sidebar .side-menu li a .bx {
	min-width: calc(60px  - ((4px + 6px) * 2));
	display: flex;
	justify-content: center;
}
/* SIDEBAR */

/* CONTENT */
#content {
	position: relative;
	width: calc(100% - 280px);
	left: 280px;
	transition: .3s ease;
}
#sidebar.hide ~ #content {
	width: calc(100% - 60px);
	left: 60px;
}

#content nav a {
	color: var(--dark);
}
#content nav .bx.bx-menu {
	cursor: pointer;
	color: var(--dark);
}
#content nav .nav-link {
	font-size: 16px;
	transition: .3s ease;
}
#content nav .nav-link:hover {
	color: var(--blue);
}
#content nav form {
	max-width: 400px;
	width: 100%;
	margin-right: auto;
}
#content nav form .form-input {
	display: flex;
	align-items: center;
	height: 36px;
}
#content nav form .form-input input {
	flex-grow: 1;
	padding: 0 16px;
	height: 100%;
	border: none;
	background: var(--grey);
	border-radius: 36px 0 0 36px;
	outline: none;
	width: 100%;
	color: var(--dark);
}

#content nav form .form-input button {
	width: 36px;
	height: 100%;
	display: flex;
	justify-content: center;
	align-items: center;
	background: var(--blue);
	color: var(--light);
	font-size: 18px;
	border: none;
	outline: none;
	border-radius: 0 36px 36px 0;
	cursor: pointer;
}
#content nav .notification {
	font-size: 20px;
	position: relative;
}
#content nav .notification .num {
	position: absolute;
	top: -6px;
	right: -6px;
	width: 20px;
	height: 20px;
	border-radius: 50%;
	border: 2px solid var(--light);
	background: var(--red);
	color: var(--light);
	font-weight: 700;
	font-size: 12px;
	display: flex;
	justify-content: center;
	align-items: center;
}
#content nav .profile img {
	width: 36px;
	height: 36px;
	object-fit: cover;
	border-radius: 50%;
}
#content nav .switch-mode {
	display: block;
	min-width: 50px;
	height: 25px;
	border-radius: 25px;
	background: var(--grey);
	cursor: pointer;
	position: relative;
}
#content nav .switch-mode::before {
	content: '';
	position: absolute;
	top: 2px;
	left: 2px;
	bottom: 2px;
	width: calc(25px - 4px);
	background: var(--blue);
	border-radius: 50%;
	transition: all .3s ease;
}
#content nav #switch-mode:checked + .switch-mode::before {
	left: calc(100% - (25px - 4px) - 2px);
}
/* NAVBAR */
#content nav {
	height: 56px;
	background: var(--light);
	padding: 0 24px;
	display: flex;
	align-items: center;
	grid-gap: 24px;
	font-family: var(--lato);
	position: sticky;
	top: 0;
	left: 0;
    margin-right: 30px;
}




/* MAIN */
#content main {
	width: 100%;
	padding: 36px 24px;
	font-family: var(--poppins);
	max-height: calc(100vh - 56px);
	overflow-y: auto;
}
#content main .head-title {
	display: flex;
	align-items: center;
	justify-content: space-between;
	grid-gap: 16px;
	flex-wrap: wrap;
}
#content main .head-title .left h1 {
	font-size: 36px;
	font-weight: 600;
	margin-bottom: 10px;
	color: var(--dark);
}
#content main .head-title .left .breadcrumb {
	display: flex;
	align-items: center;
	grid-gap: 16px;
}
#content main .head-title .left .breadcrumb li {
	color: var(--dark);
}
#content main .head-title .left .breadcrumb li a {
	color: var(--dark-grey);
	pointer-events: none;
}
#content main .head-title .left .breadcrumb li a.active {
	color: var(--blue);
	pointer-events: unset;
}
#content main .head-title .btn-download {
	height: 36px;
	padding: 0 16px;
	border-radius: 36px;
	background: var(--blue);
	color: var(--light);
	display: flex;
	justify-content: center;
	align-items: center;
	grid-gap: 10px;
	font-weight: 500;
}




#content main .box-info {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
	grid-gap: 24px;
	margin-top: 36px;
}
#content main .box-info li {
	padding: 24px;
	background: var(--light);
	border-radius: 20px;
	display: flex;
	align-items: center;
	grid-gap: 24px;
}
#content main .box-info li .bx {
	width: 80px;
	height: 80px;
	border-radius: 10px;
	font-size: 36px;
	display: flex;
	justify-content: center;
	align-items: center;
}
#content main .box-info li:nth-child(1) .bx {
	background: var(--light-blue);
	color: var(--blue);
}
#content main .box-info li:nth-child(2) .bx {
	background: var(--light-yellow);
	color: var(--yellow);
}
#content main .box-info li:nth-child(3) .bx {
	background: var(--light-orange);
	color: var(--orange);
}
#content main .box-info li .text h3 {
	font-size: 24px;
	font-weight: 600;
	color: var(--dark);
}
#content main .box-info li .text p {
	color: var(--dark);	
}


.content-wrapper {
    max-width: 1200px;
    margin: auto;
    width: 100%;
    transition: all 0.3s ease;
    padding: 0 16px;
}

#sidebar.hide ~ #content .content-wrapper {
    max-width: 1200px; /* atau bisa kamu ganti 960px/1100px sesuai selera */
}



#content main .table-data {
	display: flex;
	flex-wrap: wrap;
	grid-gap: 24px;
	margin-top: 24px;
	width: 100%;
	color: var(--dark);
}
#content main .table-data > div {
	border-radius: 20px;
	background: var(--light);
	padding: 24px;
	overflow-x: auto;
}
#content main .table-data .head {
	display: flex;
	align-items: center;
	grid-gap: 16px;
	margin-bottom: 24px;
}
#content main .table-data .head h3 {
	margin-right: auto;
	font-size: 24px;
	font-weight: 600;
}
#content main .table-data .head .bx {
	cursor: pointer;
}

#content main .table-data .order {
	flex-grow: 1;
	flex-basis: 500px;
}
#content main .table-data .order table {
	width: 100%;
	border-collapse: collapse;
}
#content main .table-data .order table th {
	padding-bottom: 12px;
	font-size: 13px;
	text-align: left;
	border-bottom: 1px solid var(--grey);
}
#content main .table-data .order table td {
	padding: 16px 0;
}
#content main .table-data .order table tr td:first-child {
	display: flex;
	align-items: center;
	grid-gap: 12px;
	padding-left: 6px;
}
#content main .table-data .order table td img {
	width: 36px;
	height: 36px;
	border-radius: 50%;
	object-fit: cover;
}
#content main .table-data .order table tbody tr:hover {
	background: var(--grey);
}
#content main .table-data .order table tr td .status {
	font-size: 10px;
	padding: 6px 16px;
	color: var(--light);
	border-radius: 20px;
	font-weight: 700;
}
#content main .table-data .order table tr td .status.completed {
	background: var(--blue);
}
#content main .table-data .order table tr td .status.process {
	background: var(--yellow);
}
#content main .table-data .order table tr td .status.pending {
	background: var(--orange);
}


#content main .table-data .todo {
	flex-grow: 1;
	flex-basis: 300px;
}
#content main .table-data .todo .todo-list {
	width: 100%;
}
#content main .table-data .todo .todo-list li {
	width: 100%;
	margin-bottom: 16px;
	background: var(--grey);
	border-radius: 10px;
	padding: 14px 20px;
	display: flex;
	justify-content: space-between;
	align-items: center;
}
#content main .table-data .todo .todo-list li .bx {
	cursor: pointer;
}
#content main .table-data .todo .todo-list li.completed {
	border-left: 10px solid var(--blue);
}
#content main .table-data .todo .todo-list li.not-completed {
	border-left: 10px solid var(--orange);
}
#content main .table-data .todo .todo-list li:last-child {
	margin-bottom: 0;
}
/* MAIN */
/* CONTENT */

.product-img {
    width: 100%;
    height: 250px; /* Atur tinggi tetap */
    object-fit: cover; /* Gambar tetap proporsional dan memenuhi area */
    border-top-left-radius: 0.375rem;
    border-top-right-radius: 0.375rem;
}




@media screen and (max-width: 768px) {
	#sidebar {
		width: 200px;
	}

	#content {
		width: calc(100% - 60px);
		left: 200px;
	}

	#content nav .nav-link {
		display: none;
	}
}






@media screen and (max-width: 576px) {
	#content nav form .form-input input {
		display: none;
	}

	#content nav form .form-input button {
		width: auto;
		height: auto;
		background: transparent;
		border-radius: none;
		color: var(--dark);
	}

	#content nav form.show .form-input input {
		display: block;
		width: 100%;
	}
	#content nav form.show .form-input button {
		width: 36px;
		height: 100%;
		border-radius: 0 36px 36px 0;
		color: var(--light);
		background: var(--red);
	}

	#content nav form.show ~ .notification,
	#content nav form.show ~ .profile {
		display: none;
	}

	#content main .box-info {
		grid-template-columns: 1fr;
	}

	#content main .table-data .head {
		min-width: 420px;
	}
	#content main .table-data .order table {
		min-width: 420px;
	}
	#content main .table-data .todo .todo-list {
		min-width: 420px;
	}
}

        /* Profile Image Styling */
        .profile-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: white; /* Latar belakang putih */
            padding: 3px; /* Padding agar lebih rapi */
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.2); /* Efek bayangan */
            position: relative;
            top: -10px;
        }

		#sidebar.hide {
    width: 0;
    overflow: hidden;
}
#sidebar.hide ~ #content {
    left: 0;
    width: 100%;
}


/* Tambahkan transisi untuk efek toggle */
#sidebar {
  transition: width 0.3s ease;
}
.carousel-item {
  height: 500px;
  position: relative;
}

.carousel-item img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: 0 15%;
}

.carousel-item::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  height: 100%;
  width: 100%;
  background-color: rgba(0, 0, 0, 0.4);
  z-index: 1;
}

.carousel-caption {
  z-index: 2;
  position: absolute;
}

@media (max-width: 768px) {
  .carousel-item {
    height: 300px;
  }
}

#loader {
  position: fixed;
  width: 100%;
  height: 100%;
  background-color: white;
  z-index: 9999;
  display: flex;
  justify-content: center;
  align-items: center;
  transition: opacity 0.5s ease;
}

#loader.fade-out {
  opacity: 0;
  visibility: hidden;
}
#product-categories img {
    transition: transform 0.3s ease;
  }

  #product-categories img:hover {
    transform: scale(1.25);
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
  }

  #product-categories p {
    font-size: 0.95rem;
	
  }
  .category-item p {
    transition: transform 0.3s ease;
  }

  .category-item:hover p {
    transform: translateY(11px);
  }

  .row.flex-nowrap {
  display: flex;
  overflow-x: auto;
  scrollbar-width: none; /* Firefox */
}

.row.flex-nowrap::-webkit-scrollbar {
  display: none; /* Chrome, Safari */
}

.row.flex-nowrap > .col-8 {
  flex: 0 0 auto;
}

/* hight */
  /* Tombol bulat putih dengan icon oranye */
  .scroll-btn {
    background-color: white;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    border: none;
  }

  .scroll-btn i {
    color: orange;
    font-size: 18px;
  }

  .scroll-btn:hover {
    background-color: #f9f9f9;
    transform: scale(1.05);
  }

  /* Hapus background abu-abu */
  #galleryRow {
    background-color: transparent;
    scrollbar-width: none; /* Firefox */
  }

  #galleryRow::-webkit-scrollbar {
    display: none; /* Chrome, Safari */
  }

  /* Pastikan wrapper punya posisi relatif agar tombol posisi absolut tetap */
  .highlighted-gallery-wrapper {
    position: relative;
  }

  /* Responsive: sembunyikan tombol di layar kecil */
  @media (max-width: 768px) {
    .scroll-btn {
      display: none;
    }
  }
  .merch{
	color: #4017d6ff;
}
</style>


    </style>
</head>
<body>
	<div id="loader">
		<div class="spinner-border text-primary" role="status">
		  <span class="visually-hidden">Loading...</span>
		</div>
	  </div>
     <!-- SIDEBAR -->
	<section id="sidebar">
		<a href="#" class="brand">
			<i class='bx bxs-smile'></i>
			<span class="text">Sekai<span class="merch">Merch</span></span>
		</a>
		<ul class="side-menu top">
			<li>
                <a href="{{ route('home') }}">
					<i class='bx bxs-dashboard'></i>
					<span class="text">Dashboard</span>
				</a>
			</li>
			<li class="active">
				<a href="{{ route('store') }}">
					<i class='bx bxs-shopping-bag-alt'></i>
					<span class="text">My Store</span>
				</a>
			</li>
			<li>
				<a href="/transactions">
					<i class='bx bxs-doughnut-chart' ></i>
					<span class="text">Analytics</span>
				</a>
			</li>
			<li>
				<a href="#">
					<i class='bx bxs-message-dots' ></i>
					<span class="text">Message</span>
				</a>
			</li>
			<li>
				<a href="#">
					<i class='bx bxs-group' ></i>
					<span class="text">Team</span>
				</a>
			</li>
		</ul>
		<ul class="side-menu">
			<li>
				<a href="#">
					<i class='bx bxs-cog' ></i>
					<span class="text">Settings</span>
				</a>
			</li>
		</ul>
	</section>
	<!-- SIDEBAR -->

    <!-- CONTENT -->
	<section id="content">
		<!-- NAVBAR -->
		<nav>
			<i class='bx bx-menu' id="toggle-sidebar"></i>
			<a href="#" class="nav-link">Store</a>
			<form action="#">
				<div class="form-input">
					<input type="search" placeholder="Search...">
					<button type="submit" class="search-btn"><i class='bx bx-search' ></i></button>
				</div>
			</form>
			<input type="checkbox" id="switch-mode" hidden>
			<label for="switch-mode" class="switch-mode"></label>

			<a href="#" class="profile">
				
			</a>
		</nav>
		<!-- NAVBAR -->

		<section id="home" >
			<div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
			  <div class="carousel-indicators">
				<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
				<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
				<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
			  </div>
			  <div class="carousel-inner">
				<div class="carousel-item active">
				  <img src="https://static.wikia.nocookie.net/b849b26c-3b46-492a-8831-e5397503080f/scale-to-width/2500" class="d-block w-100" alt="...">
				  <div class="carousel-caption">
					<h5>Your merch is waiting for you</h5>
					<p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Doloremque consequatur inventore velit sint. Amet, veritatis!</p>
					<p><a href="More.html" class="btn btn-warning mt3">Learn more</a></p>
				  </div>
				</div>
				<div class="carousel-item">
				  <img src="https://toastithink.com/cdn/shop/files/vbs_a5589dc7-44d1-48b8-a407-2c2eb68279e7.jpg?v=1716248108&width=2500" class="d-block w-100" alt="...">
				  <div class="carousel-caption">
					<h5>Your merch is waiting for you</h5>
					<p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Doloremque consequatur inventore velit sint. Amet, veritatis!</p>
					<p><a href="More.html" class="btn btn-warning mt3">Learn more</a></p>
				  </div>
				</div>
				<div class="carousel-item">
				  <img src="https://i0.wp.com/vocasphere.net/wp-content/uploads/2021/02/proseka-merch-1.jpg?fit=900%2C506&ssl=1" class="d-block w-100" alt="...">
				  <div class="carousel-caption">
					<h5>Your merch is waiting for you</h5>
					<p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Doloremque consequatur inventore velit sint. Amet, veritatis!</p>
					<p><a href="More.html" class="btn btn-warning mt3">Learn more</a></p>
				  </div>
				</div>
			  </div>
			  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
				<span class="carousel-control-prev-icon" aria-hidden="true"></span>
				<span class="visually-hidden">Previous</span>
			  </button>
			  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
				<span class="carousel-control-next-icon" aria-hidden="true"></span>
				<span class="visually-hidden">Next</span>
			  </button>
			</div>
		  </section>
  
		  <section id="product-categories" class="container mt-5 mb-5">
			<div class="row mb-4">
				<div class="col">
			<h3 class="fw-bold mb-4">Product Categories</h3>
		</div>
	</div>
			<div class="row justify-content-center text-center g-4">
			  <div class="col-6 col-md-2 category-item">
				<img src="https://cdn.kyou.id/items/410601-nendoroid-hatsune-miku-tozasareta-mado-no-sekai-ver-project-sekai-colorful-stage-a-miku-who-cant-sing-1686857191.jpg" class="img-fluid rounded shadow-sm" alt="Nendoroid">
				<p class="mt-2 fw-semibold">Nendoroid</p>
			  </div>
			  <div class="col-6 col-md-2 category-item">
				<img src="https://images.tokopedia.net/img/cache/700/product-1/2019/7/3/5804803/5804803_5bc488c8-5f26-4611-824c-2bef7f192ef5" class="img-fluid rounded shadow-sm" alt="Figma">
				<p class="mt-2 fw-semibold">Figma</p>
			  </div>
			  <div class="col-6 col-md-2 category-item">
				<img src="https://cdn.kyou.id/items/380151-per-pack-project-sekai-colorful-stage-feat-hatsune-miku-wafer-card-10-2129978796.jpg.webp" class="img-fluid rounded shadow-sm" alt="Model Kit">
				<p class="mt-2 fw-semibold">Wafer Cards</p>
			  </div>
			  <div class="col-6 col-md-2 category-item">
				<a href="{{ route('plush') }}" class="text-decoration-none text-dark">
					<img src="https://cdn.kyou.id/items/443752-project-sekai-colorful-stage-feat-hatsune-miku-nesoberi-plush-otori-emu-brand-new-style-s-16cm.jpg.webp" class="img-fluid rounded shadow-sm" alt="Plush">
				  <p class="mt-2 fw-semibold">Plush</p>
				</a>
			  </div>
			  <div class="col-6 col-md-2 category-item">
				<a href="{{ route('manga') }}" class="text-decoration-none text-dark">
				  <img src="https://cdn.kyou.id/items/166773-project-sekai-colorful-stage-feat-hatsune-miku-x-zozotown-25ji-yoisaki-kanade-all-goods-set-acrylic-stand-clear-file-badge.jpg.webp" class="img-fluid rounded shadow-sm" alt="manga">
				  <p class="mt-2 fw-semibold">Acrylic Stand</p>
				</a>
			  </div>
			  
		  </section>
		  

    <div class="main" style="margin-top: 100px;">
        <div class="content-wrapper">
        <div class="row mt-5">
          <!-- Produk 1 -->
		  <h3 class="fw-bold mb-4"> Product best saller</h3>
<div class="col-md-4 mb-4">
    <div class="card card-product">
        <img src="https://cdn.kyou.id/items/370971-premium-desktop-x-decorate-figure-kanade-yoisaki-project-sekai-colorful-stage.jpg.webp" class="card-img-top product-img" alt="Produk A">
        <div class="card-body">
            <h5 class="card-title">Figure N25</h5>
            <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellendus perferendis excepturi temporibus? Nam, quod laudantium?</p>
            <p class="text-success fw-bold">Rp 300.000/Figure</p>
            <a href="#" class="btn btn-primary w-100">Beli</a>
        </div>
    </div>
</div>

<!-- Produk 2 -->
<div class="col-md-4 mb-4">
    <div class="card card-product">
        <img src="https://cdn.kyou.id/items/475568-nendoroid-hatsune-miku-hirakareta-mado-no-sekai-ver-project-sekai-colorful-stage-a-miku-who-cant-sing.jpg.webp" class="card-img-top product-img" alt="Produk B">
        <div class="card-body">
            <h5 class="card-title">Figure Miku</h5>
            <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsa blanditiis excepturi modi quibusdam animi accusamus.</p>
            <p class="text-success fw-bold">Rp 760,000</p>
            <a href="#" class="btn btn-primary w-100">Beli</a>
        </div>
    </div>
</div>

<!-- Produk 3 -->
<div class="col-md-4 mb-4">
    <div class="card card-product">
        <img src="https://cdn.kyou.id/items/474657-project-sekai-colorful-stage-feat-hatsune-miku-paper-shadow-art-mini-sa-m41-25-ji-night-code-de.jpg.webp" class="card-img-top product-img" alt="Produk C">
        <div class="card-body">
            <h5 class="card-title">Paper Shadow Art</h5>
            <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Assumenda, rerum aut. Modi totam at quod?</p>
            <p class="text-success fw-bold">Rp 280,000</p>
            <a href="#" class="btn btn-primary w-100">Beli</a>
        </div>
    </div>
</div>

<section class="highlighted-gallery container mt-5 position-relative">
	<h4 class="fw-bold mb-3">Highlighted Product Gallery</h4>
  
	<div class="highlighted-gallery-wrapper">

		<!-- Tombol Geser Kiri -->
		<button id="scrollLeft" class="btn scroll-btn position-absolute top-50 start-0 translate-middle-y">
		  <i class="fas fa-chevron-left"></i>
		</button>
	  
		<!-- Galeri scrollable -->
		<div id="galleryRow" class="d-flex overflow-auto px-5">
		    <div class="flex-shrink-0 me-3" style="width: 250px;">
				<img src="https://tcgrepublic.com/media/binary/000/491/433/491433.jpg" class="img-fluid rounded shadow-sm" alt="Banner 1">
			  </div>
			  <div class="flex-shrink-0 me-3" style="width: 250px;">
				<img src="https://tcgrepublic.com/media/binary/000/615/144/615144.jpg" class="img-fluid rounded shadow-sm" alt="Banner 2">
			  </div>
			  <div class="flex-shrink-0 me-3" style="width: 250px;">
				<img src="https://tcgrepublic.com/media/binary/000/615/080/615080.jpg" class="img-fluid rounded shadow-sm" alt="Banner 2">
			  </div>
			  <div class="flex-shrink-0 me-3" style="width: 250px;">
				<img src="https://tcgrepublic.com/media/binary/000/686/726/686726.jpg" class="img-fluid rounded shadow-sm" alt="Banner 2">
			  </div>
			  <div class="flex-shrink-0 me-3" style="width: 250px;">
				<img src="https://tcgrepublic.com/media/binary/000/687/263/687263.jpg" class="img-fluid rounded shadow-sm" alt="Banner 2">
			  </div>
			  <div class="flex-shrink-0 me-3" style="width: 250px;">
				<img src="https://tcgrepublic.com/media/binary/000/686/744/686744.jpg" class="img-fluid rounded shadow-sm" alt="Banner 2">
			  </div>
			  <div class="flex-shrink-0 me-3" style="width: 250px;">
				<img src="https://tcgrepublic.com/media/binary/000/686/741/686741.jpg" class="img-fluid rounded shadow-sm" alt="Banner 2">
			  </div>
			  <div class="flex-shrink-0 me-3" style="width: 250px;">
				<img src="https://tcgrepublic.com/media/binary/000/686/693/686693.jpg" class="img-fluid rounded shadow-sm" alt="Banner 2">
			  </div>
			  <div class="flex-shrink-0 me-3" style="width: 250px;">
				<img src="https://tcgrepublic.com/media/binary/000/687/267/687267.jpg" class="img-fluid rounded shadow-sm" alt="Banner 2">
			  </div>
			  <div class="flex-shrink-0 me-3" style="width: 250px;">
				<img src="https://tcgrepublic.com/media/binary/000/686/723/686723.jpg" class="img-fluid rounded shadow-sm" alt="Banner 2">
			  </div>
			  <div class="flex-shrink-0 me-3" style="width: 250px;">
				<img src="https://tcgrepublic.com/media/binary/000/577/737/577737.jpg" class="img-fluid rounded shadow-sm" alt="Banner 2">
			  </div>
		</div>
	  
		<!-- Tombol Geser Kanan -->
		<button id="scrollRight" class="btn scroll-btn position-absolute top-50 end-0 translate-middle-y">
		  <i class="fas fa-chevron-right"></i>
		</button>
	  
	  </div>
	  
  
  <section class="trending-series container mt-5">
	<h4 class="fw-bold mb-3">Popular & Trending Series</h4>
	<div class="row flex-nowrap overflow-auto">
	  <div class="col-8 col-md-4 col-lg-3 me-3">
		<img src="https://tcgrepublic.com/media/binary/000/686/711/686711.jpg" class="img-fluid rounded shadow-sm" alt="Series 1">
	  </div>
	  <div class="col-8 col-md-4 col-lg-3 me-3">
		<img src="https://tcgrepublic.com/media/binary/000/483/729/483729.jpg" class="img-fluid rounded shadow-sm" alt="Series 2">
	  </div>
	  <div class="col-8 col-md-4 col-lg-3 me-3">
		<img src="https://tcgrepublic.com/media/binary/000/615/099/615099.jpg" class="img-fluid rounded shadow-sm" alt="Series 2">
	  </div>
	  	  <div class="col-8 col-md-4 col-lg-3 me-3">
		<img src="https://tcgrepublic.com/media/binary/000/577/714/577714.jpg" class="img-fluid rounded shadow-sm" alt="Series 2">
	  </div>
	  <!-- Tambahkan lebih banyak jika perlu -->
	</div>
  </section>
  

		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
		</script>
    <script>
	window.addEventListener("load", function () {
    const loader = document.getElementById("loader");
    setTimeout(() => {
      loader.classList.add("fade-out");
    }, 1500); // 1.5 detik loading
  });
		// Seleksi tombol toggle sidebar
const toggleBtn = document.getElementById('toggle-sidebar');

// Seleksi sidebar
const sidebar = document.getElementById('sidebar');

// Tambahkan event listener pada tombol toggle
toggleBtn.addEventListener('click', () => {
  // Toggle class 'hide' pada sidebar
  sidebar.classList.toggle('hide');
});

  const gallery = document.getElementById('galleryRow');
  document.getElementById('scrollLeft').addEventListener('click', () => {
    gallery.scrollBy({ left: -300, behavior: 'smooth' });
  });
  document.getElementById('scrollRight').addEventListener('click', () => {
    gallery.scrollBy({ left: 300, behavior: 'smooth' });
  });


	</script>
</body>
</html>
