<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Development Area</title>
	<!-- ALL CSS FILES  -->
	<link rel="stylesheet" href={{ asset("assets/css/bootstrap.min.css") }}>
	<link rel="stylesheet" href={{ asset("assets/css/style.css") }}>
	<link rel="stylesheet" href={{ asset("assets/css/responsive.css") }}>
	<style>
		.gallery{
			img{
				width: 150px;
				height: 150px;
				object-fit: cover;
			}
		}
	</style>
</head>
<body>
    @section('content')
    @show

	<!-- JS FILES  -->
	<script src={{ asset("assets/js/jquery-3.4.1.min.js") }}></script>
	<script src={{ asset("assets/js/popper.min.js") }}></script>
	<script src={{ asset("assets/js/bootstrap.min.js") }}></script>
</body>
</html>