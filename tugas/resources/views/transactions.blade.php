<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<title>Transactions</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
	<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
	<style>
		h1 {
			text-align: center;
			margin-bottom: 30px;
			color: var(--blue);
		}

		table {
			width: 100%;
			border-collapse: collapse;
			background-color: var(--grey);
			border-radius: 10px;
			overflow: hidden;
		}

		th,
		td {
			padding: 15px;
			text-align: left;
		}

		th {
			background-color: var(--blue);
			color: var(--light);
			font-weight: bold;
		}

		tr:nth-child(even) {
			background-color: var(--light-blue);
		}

		tr:hover {
			background-color: #609ef5ff;
		}

		.btn {
			padding: 7px 14px;
			border: none;
			border-radius: 20px;
			font-size: 0.9rem;
			cursor: pointer;
			text-decoration: none;
			transition: background 0.3s ease;
		}

		.btn-success {
			background-color: #73abfaff;
			color: #562f05;
		}

		.btn-success:hover {
			background-color: #4d97ffff;
		}

		.btn-danger {
			background-color: #ff6b6b;
			color: white;
		}

		.btn-danger:hover {
			background-color: #ff8787;
		}

		#sidebar.hide~#content {
			left: 0;
			width: 100%;
		}


		/* SIDEBAR */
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
			min-width: calc(60px - ((4px + 6px) * 2));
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

		#sidebar.hide~#content {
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

		#content nav #switch-mode:checked+.switch-mode::before {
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

		#sidebar.hide~#content .content-wrapper {
			max-width: 1200px;
			/* atau bisa kamu ganti 960px/1100px sesuai selera */
		}



		#content main .table-data {
			display: flex;
			flex-wrap: wrap;
			grid-gap: 24px;
			margin-top: 24px;
			width: 100%;
			color: var(--dark);
		}

		#content main .table-data>div {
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
			height: 250px;
			/* Atur tinggi tetap */
			object-fit: cover;
			/* Gambar tetap proporsional dan memenuhi area */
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

			#content nav form.show~.notification,
			#content nav form.show~.profile {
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
			background-color: white;
			/* Latar belakang putih */
			padding: 3px;
			/* Padding agar lebih rapi */
			box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.2);
			/* Efek bayangan */
			position: relative;
			top: -10px;
		}

		#sidebar.hide {
			width: 0;
			overflow: hidden;
		}

		#sidebar.hide~#content {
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
			scrollbar-width: none;
			/* Firefox */
		}

		.row.flex-nowrap::-webkit-scrollbar {
			display: none;
			/* Chrome, Safari */
		}

		.row.flex-nowrap>.col-8 {
			flex: 0 0 auto;
		}

		/* hight */
		/* Tombol bulat putih dengan icon oranye */
		.scroll-btn {
			background-color: white;
			border-radius: 50%;
			width: 40px;
			height: 40px;
			box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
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
			scrollbar-width: none;
			/* Firefox */
		}

		#galleryRow::-webkit-scrollbar {
			display: none;
			/* Chrome, Safari */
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

		.merch {
			color: #4017d6ff;
		}
	</style>
</head>

<body>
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
			<li>
				<a href="{{ route('store') }}">
					<i class='bx bxs-shopping-bag-alt'></i>
					<span class="text">My Store</span>
				</a>
			</li>
			<li class="active">
				<a href="/transactions">
					<i class='bx bxs-doughnut-chart'></i>
					<span class="text">Analytics</span>
				</a>
			</li>
			<li>
				<a href="#">
					<i class='bx bxs-message-dots'></i>
					<span class="text">Message</span>
				</a>
			</li>
			<li>
				<a href="#">
					<i class='bx bxs-group'></i>
					<span class="text">Team</span>
				</a>
			</li>
		</ul>
		<ul class="side-menu">
			<li>
				<a href="#">
					<i class='bx bxs-cog'></i>
					<span class="text">Settings</span>
				</a>
			</li>
		</ul>
	</section>
	<section id="content">
		<!-- NAVBAR -->
		<nav>
			<i class='bx bx-menu' id="toggle-sidebar"></i>
			<a href="#" class="nav-link">Store</a>
			<form action="#">
				<div class="form-input">
					<input type="search" placeholder="Search...">
					<button type="submit" class="search-btn"><i class='bx bx-search'></i></button>
				</div>
			</form>
			<input type="checkbox" id="switch-mode" hidden>
			<label for="switch-mode" class="switch-mode"></label>

			<a href="#" class="profile">

			</a>
		</nav>
		<!-- SIDEBAR -->
		<h1>Transactions</h1>
		<table>
			<thead>
				<tr>
					<th>ID</th>
					<th>User Name</th>
					<th>Email</th>
					<th>Item Title</th>
					<th>Price</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				@foreach($transactions as $transaction)
					<tr>
						<td>{{ $transaction->id }}</td>
						<td>{{ $transaction->user_name }}</td>
						<td>{{ $transaction->email }}</td>
						<td>{{ $transaction->manga_title }}</td>
						<td>{{ $transaction->price }}</td>
						<td style="padding: 15px; text-align: left; white-space: nowrap;">
							<a href="{{ route('transactions.edit', $transaction->id) }}" class="btn btn-success"
								style="margin-right: 10px;">Edit</a>
							<form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST"
								style="display: inline;">
								@csrf
								@method('DELETE')
								<button type="submit" class="btn btn-danger">Delete</button>
							</form>
						</td>
					</tr>
				@endforeach
			</tbody>
		</table>

		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
			integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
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