<title> Contact Us for Support & Inquiries
</title>
<?php include("./include/link.php"); ?>


<?php include("./include/header.php"); ?>











<!-- Hero Section -->
<div class="hero-mainer-contact-us ">
    <h1 class="text-neutral-100 custom-h1 custom-font-bold">Get In Touch With Us</h1>

</div>
</div>
<div class="content mt-17 overflow-x-hidden">
    <!--Convinced-->


    <!--Drop Us-->

    <form class="contact-form" method="POST" action="./include/co-send.php">
        <input type="hidden" name="_token">
        <div class="messages"></div>
        <div class="drop-mainer container-fluid px-5 d-flex justify-content-center align-items-center">
            <div class="drop-child">
                <span class="drop-title">Drop Us A Line</span>
                <div class="d-flex flex-wrap gap-3 my-3">
                    <div class="d-flex flex-column flex-fill">
                        <label class="drop-label">First Name*</label>
                        <input class="drop-inp form-control" placeholder="Enter First Name" type="text" id="form_name"
                            name="first_name">
                    </div>
                    <div class="d-flex flex-column flex-fill">
                        <label class="drop-label">Last Name*</label>
                        <input class="drop-inp form-control" placeholder="Enter Last Name" id="form_lastname"
                            type="text" name="last_name">
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-3 my-3">
                    <div class="d-flex flex-column flex-fill">
                        <label class="drop-label">Email*</label>
                        <input class="drop-inp form-control" id="form_email" placeholder="Enter Email" type="email"
                            name="email">
                    </div>
                    <div class="d-flex flex-column flex-fill">
                        <label class="drop-label">Select Department*</label>
                        <select class="form-select form-select-lg" id="form-select" name="department" required="">
                            <option selected="" disabled="" value="">Select a department</option>
                            <option value="Sales">Sales</option>
                            <option value="Marketing">Marketing</option>
                            <option value="Customer Support">Customer Support</option>
                        </select>

                    </div>
                </div>
                <div class="d-flex flex-column">
                    <label class="drop-label">Message</label>
                    <textarea class="drop-txtarea form-control" id="form_message" name="message"
                        placeholder="Your message"></textarea>
                </div>
                <button type="submit" class="drop-btn">Send Message</button>
            </div>
        </div>
    </form>
</div>
<?php include("./include/footer.php"); ?>