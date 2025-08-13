<?php include 'header.php'; ?>

<div class="container mt-5">
    <h3 class="text-primary mb-4">Contact Us</h3>

    <div class="row">
        <div class="col-md-6">
            <form method="post" action="">
                <div class="mb-3">
                    <label>Your Name</label>
                    <input type="text" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Email Address</label>
                    <input type="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Message</label>
                    <textarea class="form-control" rows="5" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>

        <div class="col-md-6">
            <h5 class="text-primary">Contact Info</h5>
            <p><i class="bi bi-geo-alt-fill"></i> 123 Auction Pro, Abuja, Nigeria</p>
            <p><i class="bi bi-telephone-fill"></i> +234 800 000 0000</p>
            <p><i class="bi bi-envelope-fill"></i> support@auctionpro.com</p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
