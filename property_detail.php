<?php
session_start();
require "includes/database_connect.php";

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
$property_id = isset($_GET['property_id']) ? intval($_GET['property_id']) : 5;

$sql_1 = "SELECT *, p.id AS property_id, p.name AS property_name, c.name AS city_name
          FROM properties p
          INNER JOIN cities c ON p.city_id = c.id
          WHERE p.id = $property_id";

$result_1 = mysqli_query($conn, $sql_1);

if (!$result_1) {
    echo "Something went wrong!";
    exit;
}

$property = mysqli_fetch_assoc($result_1);

if (!$property) {
    echo "Property not found!";
    exit;
}

$sql_2 = "SELECT * FROM testimonials WHERE property_id = $property_id";
$result_2 = mysqli_query($conn, $sql_2);

if (!$result_2) {
    echo "Something went wrong!";
    exit;
}

$testimonials = mysqli_fetch_all($result_2, MYSQLI_ASSOC);

$sql_3 = "SELECT a.*
          FROM amenities a
          INNER JOIN properties_amenities pa ON a.id = pa.amenity_id
          WHERE pa.property_id = $property_id";

$result_3 = mysqli_query($conn, $sql_3);

if (!$result_3) {
    echo "Something went wrong!";
    exit;
}

$amenities = mysqli_fetch_all($result_3, MYSQLI_ASSOC);

$sql_4 = "SELECT * FROM interested_users_properties
          WHERE property_id = $property_id";

$result_4 = mysqli_query($conn, $sql_4);

if (!$result_4) {
    echo "Something went wrong!";
    exit;
}

$interested_users = mysqli_fetch_all($result_4, MYSQLI_ASSOC);
$interested_users_count = mysqli_num_rows($result_4);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta name="viewport" content="width=device-width, initial-scale=1">

<title><?= $property['property_name']; ?> | PG Life</title>

<?php
include "includes/head_links.php";
?>

<link href="css/property_detail.css" rel="stylesheet">

</head>

<body>

<?php
include "includes/header.php";
?>

<!-- BREADCRUMB -->

<nav aria-label="breadcrumb">
<ol class="breadcrumb py-2">

<li class="breadcrumb-item">
<a href="index.php">Home</a>
</li>

<li class="breadcrumb-item">
<a href="property_list.php?city=<?= $property['city_name']; ?>">
<?= $property['city_name']; ?>
</a>
</li>

<li class="breadcrumb-item active">
<?= $property['property_name']; ?>
</li>

</ol>
</nav>


<!-- PROPERTY IMAGES -->

<div id="property-images" class="carousel slide" data-ride="carousel">

<ol class="carousel-indicators">

<?php
$property_images = glob("img/properties/" . $property['property_id'] . "/*");

foreach ($property_images as $index => $property_image) {
?>

<li
data-target="#property-images"
data-slide-to="<?= $index ?>"
class="<?= $index == 0 ? 'active' : '' ?>">
</li>

<?php
}
?>

</ol>


<div class="carousel-inner">

<?php
foreach ($property_images as $index => $property_image) {
?>

<div class="carousel-item <?= $index == 0 ? 'active' : '' ?>">

<img
class="d-block w-100"
src="<?= $property_image ?>"
alt="Property Image">

</div>

<?php
}
?>

</div>


<a
class="carousel-control-prev"
href="#property-images"
role="button"
data-slide="prev">

<span class="carousel-control-prev-icon"></span>

<span class="sr-only">
Previous
</span>

</a>


<a
class="carousel-control-next"
href="#property-images"
role="button"
data-slide="next">

<span class="carousel-control-next-icon"></span>

<span class="sr-only">
Next
</span>

</a>

</div>


<!-- PROPERTY SUMMARY -->

<div class="property-summary page-container">

<div class="row no-gutters justify-content-between">

<?php

$total_rating =
(
$property['rating_clean'] +
$property['rating_food'] +
$property['rating_safety']
) / 3;

$total_rating = round($total_rating,1);

?>

<div class="star-container" title="<?= $total_rating ?>">

<?php

$rating = $total_rating;

for($i=0;$i<5;$i++){

if($rating >= $i+0.8){

?>

<i class="fas fa-star"></i>

<?php

}elseif($rating >= $i+0.3){

?>

<i class="fas fa-star-half-alt"></i>

<?php

}else{

?>

<i class="far fa-star"></i>

<?php

}

}

?>

</div>


<div class="interested-container">

<?php

$is_interested = false;

foreach($interested_users as $interested_user){

if($interested_user['user_id'] == $user_id){

$is_interested = true;

}

}

if($is_interested){

?>

<i class="is-interested-image fas fa-heart" property_id="<?= $property_id ?>"></i>

<?php

}else{

?>

<i class="is-interested-image far fa-heart" property_id="<?= $property_id ?>"></i>

<?php

}

?>

<div class="interested-text">

<span class="interested-user-count">
<?= $interested_users_count ?>
</span>

interested

</div>

</div>

</div>


<div class="detail-container">

<div class="property-name">
<?= $property['property_name'] ?>
</div>

<div class="property-address">
<?= $property['address'] ?>
</div>


<div class="property-gender">

<?php

if($property['gender']=="male"){

?>

<img src="img/male.png">

<?php

}elseif($property['gender']=="female"){

?>

<img src="img/female.png">

<?php

}else{

?>

<img src="img/unisex.png">

<?php

}

?>

</div>

</div>


<div class="row no-gutters">

<div class="rent-container col-6">

<div class="rent">
₹ <?= number_format($property['rent']) ?>/-
</div>

<div class="rent-unit">
per month
</div>

</div>


<!-- BOOK NOW BUTTON -->

<div class="button-container col-6">

<a
href="#"
class="btn btn-primary"
data-toggle="modal"
data-target="#booking-modal">

Book Now

</a>

</div>

</div>

</div>


<!-- AMENITIES -->

<div class="property-amenities">

<div class="page-container">

<h1>Amenities</h1>

<div class="row justify-content-between">


<div class="col-md-auto">

<h5>Building</h5>

<?php

foreach($amenities as $amenity){

if($amenity['type']=="Building"){

?>

<div class="amenity-container">

<img src="img/amenities/<?= $amenity['icon'] ?>.svg">

<span>
<?= $amenity['name'] ?>
</span>

</div>

<?php

}

}

?>

</div>


<div class="col-md-auto">

<h5>Common Area</h5>

<?php

foreach($amenities as $amenity){

if($amenity['type']=="Common Area"){

?>

<div class="amenity-container">

<img src="img/amenities/<?= $amenity['icon'] ?>.svg">

<span>
<?= $amenity['name'] ?>
</span>

</div>

<?php

}

}

?>

</div>


<div class="col-md-auto">

<h5>Bedroom</h5>

<?php

foreach($amenities as $amenity){

if($amenity['type']=="Bedroom"){

?>

<div class="amenity-container">

<img src="img/amenities/<?= $amenity['icon'] ?>.svg">

<span>
<?= $amenity['name'] ?>
</span>

</div>

<?php

}

}

?>

</div>


<div class="col-md-auto">

<h5>Washroom</h5>

<?php

foreach($amenities as $amenity){

if($amenity['type']=="Washroom"){

?>

<div class="amenity-container">

<img src="img/amenities/<?= $amenity['icon'] ?>.svg">

<span>
<?= $amenity['name'] ?>
</span>

</div>

<?php

}

}

?>

</div>

</div>

</div>

</div>


<!-- ABOUT -->

<div class="property-about page-container">

<h1>About the Property</h1>

<p>
<?= $property['description'] ?>
</p>

</div>


<!-- RATING -->

<div class="property-rating">

<div class="page-container">

<h1>Property Rating</h1>

<div class="row align-items-center justify-content-between">


<div class="col-md-6">


<!-- CLEANLINESS -->

<div class="rating-criteria row">

<div class="col-6">

<i class="rating-criteria-icon fas fa-broom"></i>

<span class="rating-criteria-text">
Cleanliness
</span>

</div>


<div
class="rating-criteria-star-container col-6"
title="<?= $property['rating_clean'] ?>">

<?php

$rating=$property['rating_clean'];

for($i=0;$i<5;$i++){

if($rating >= $i+0.8){

?>

<i class="fas fa-star"></i>

<?php

}elseif($rating >= $i+0.3){

?>

<i class="fas fa-star-half-alt"></i>

<?php

}else{

?>

<i class="far fa-star"></i>

<?php

}

}

?>

</div>

</div>


<!-- FOOD -->

<div class="rating-criteria row">

<div class="col-6">

<i class="rating-criteria-icon fas fa-utensils"></i>

<span class="rating-criteria-text">
Food Quality
</span>

</div>


<div
class="rating-criteria-star-container col-6"
title="<?= $property['rating_food'] ?>">

<?php

$rating=$property['rating_food'];

for($i=0;$i<5;$i++){

if($rating >= $i+0.8){

?>

<i class="fas fa-star"></i>

<?php

}elseif($rating >= $i+0.3){

?>

<i class="fas fa-star-half-alt"></i>

<?php

}else{

?>

<i class="far fa-star"></i>

<?php

}

}

?>

</div>

</div>


<!-- SAFETY -->

<div class="rating-criteria row">

<div class="col-6">

<i class="rating-criteria-icon fa fa-lock"></i>

<span class="rating-criteria-text">
Safety
</span>

</div>


<div
class="rating-criteria-star-container col-6"
title="<?= $property['rating_safety'] ?>">

<?php

$rating=$property['rating_safety'];

for($i=0;$i<5;$i++){

if($rating >= $i+0.8){

?>

<i class="fas fa-star"></i>

<?php

}elseif($rating >= $i+0.3){

?>

<i class="fas fa-star-half-alt"></i>

<?php

}else{

?>

<i class="far fa-star"></i>

<?php

}

}

?>

</div>

</div>

</div>


<!-- TOTAL RATING -->

<div class="col-md-4">

<div class="rating-circle">

<?php

$total_rating=
(
$property['rating_clean']+
$property['rating_food']+
$property['rating_safety']
)/3;

$total_rating=round($total_rating,1);

?>

<div class="total-rating">
<?= $total_rating ?>
</div>


<div class="rating-circle-star-container">

<?php

$rating=$total_rating;

for($i=0;$i<5;$i++){

if($rating >= $i+0.8){

?>

<i class="fas fa-star"></i>

<?php

}elseif($rating >= $i+0.3){

?>

<i class="fas fa-star-half-alt"></i>

<?php

}else{

?>

<i class="far fa-star"></i>

<?php

}

}

?>

</div>

</div>

</div>

</div>

</div>

</div>


<!-- TESTIMONIALS -->

<div class="property-testimonials page-container">

<h1>What people say</h1>

<?php

foreach($testimonials as $testimonial){

?>

<div class="testimonial-block">

<div class="testimonial-image-container">

<img
class="testimonial-img"
src="img/man.png">

</div>

<div class="testimonial-text">

<i
class="fa fa-quote-left"
aria-hidden="true">
</i>

<p>
<?= $testimonial['content'] ?>
</p>

</div>

<div class="testimonial-name">

- <?= $testimonial['user_name'] ?>

</div>

</div>

<?php

}

?>

</div>


<!-- ================= BOOKING MODAL ================= -->

<div
class="modal fade"
id="booking-modal"
tabindex="-1"
role="dialog"
aria-labelledby="booking-heading"
aria-hidden="true">

<div
class="modal-dialog modal-dialog-centered"
role="document">

<div class="modal-content">


<div class="modal-header">

<h5
class="modal-title"
id="booking-heading">

Book <?= $property['property_name'] ?>

</h5>

<button
type="button"
class="close"
data-dismiss="modal"
aria-label="Close">

<span aria-hidden="true">
&times;
</span>

</button>

</div>


<div class="modal-body">


<!-- SUCCESS MESSAGE -->

<div
id="booking-success"
class="alert alert-success"
style="display:none;">

<strong>
✓ Booking Confirmed!
</strong>

<br>

Your booking request has been submitted successfully.

</div>


<!-- BOOKING FORM -->

<form
id="booking-form"
method="POST"
action="booking_submit.php">


<input
type="hidden"
name="property_id"
value="<?= $property_id ?>">


<div class="form-group">

<label>Name</label>

<input
type="text"
class="form-control"
name="name"
required>

</div>


<div class="form-group">

<label>Phone Number</label>

<input
type="text"
class="form-control"
name="phone"
maxlength="10"
minlength="10"
required>

</div>


<div class="form-group">

<label>Move-in Date</label>

<input
type="date"
class="form-control"
name="move_in_date"
required>

</div>


<div class="form-group">

<button
type="submit"
class="btn btn-primary btn-block">

Confirm Booking

</button>

</div>

</form>

</div>

</div>

</div>

</div>


<!-- SIGNUP / LOGIN -->

<?php

include "includes/signup_modal.php";

include "includes/login_modal.php";

?>


<!-- FOOTER -->

<?php

include "includes/footer.php";

?>


<!-- JAVASCRIPT -->

<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/property_detail.js"></script>
</body>
</html>
