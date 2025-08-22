<!-- input background image -->
<?php



?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">


</head>

<body>

    <?php require 'partials/_nav.php' ?>
    <div class="container">
        <h1>Contact</h1>
        <p>Get in touch with us</p>
    </div>
    <div class="container my-3">
        <div class="alert alert-info" role="alert">
            <h4 class="alert-heading">Contact Us</h4>
            <p>If you have any questions, feel free to reach out to us at <a href="mailto:mart@gmail.com">mart@gmail.com</a>.</p>
            <hr>
            <p class="mb-0">We're here to help you!</p>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <form>
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" placeholder="Enter your name">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" placeholder="Enter your email">
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" rows="3" placeholder="Your message"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
            <div class="col-md-6">
                <h5>Our Address</h5>
                <p> Bharatpur-10, Chitwan , Bagmati province</p>
                <h5>Phone</h5>
                <p>(123) 456-7890</p>
                <h5>Email</h5>
                <p><a href="mailto:mart@gmail.com">mart@gmail.com</a></p>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>

</html>