<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iDiscuss - Forum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>
<style>
    body {
    font-family:'Signika Negative', sans-serif;
    margin: 0;
    padding: 0;
    background-color: #000;
    color: #fff;
}

    /* Section styles */
.section {
    padding: 40px;
    text-align: center;
}

.section-content {
    background-color: #333;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.4);
}

h1 {
    font-size: 2rem;
}

/* Contact Form styles */
.contact-form {
    max-width: 400px;
    margin: 0 auto;
}

.contact-form input,
.contact-form textarea {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
    background-color: #fff;
    color: #000;
}

.contact-form button {
    background-color: #333;
    color: #fff;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.contact-form button:hover {
    background-color: #555;
}

/* contact us */
header {
    background-color: #222;
    color: #fff;
    text-align: center;
    padding: 20px;
}

header h1 {
    margin: 0;
}
main {
    display: flex;
    justify-content: space-around;
    padding: 20px;
}

.contact-method {
    text-align: center;
    background-color: #333;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
}


.contact-method img {
    width: 80px;
    height: 80px;
    margin: 10px auto;
}

.contact-method h2 {
    font-size: 1.5rem;
    margin: 10px 0;
}

.contact-method p {
    margin: 0;
    color: #bbb;
}


.contact-method a {
    display: block;
    background-color: #0077B5;
    color: #fff;
    padding: 10px 20px;
    border-radius: 5px;
    text-decoration: none;
    margin-top: 10px;
}

.contact-method a:hover {
    background-color: #005580;
}
</style>
<body>

    <?php include 'partials/_header.php'; ?>

       
          
    <!-- INSERT INTO `categories` (`category_id`, `category_name`, `category_description`, `created`) VALUES ('1', 'python', 'Python is a high-level, general-purpose programming language', current_timestamp()); -->

    

    <!-- Contact Us Section -->
    <section id="contact" class="section">
        <div class="section-content">
            <h1>Contact Us</h1>
            <div class="contact-form">
                <!-- Your contact form and information here -->
                <main>
                    <div class="contact-method">
                        <img src="https://png.pngtree.com/png-vector/20221018/ourmid/pngtree-whatsapp-mobile-software-icon-png-image_6315991.png" alt="WhatsApp">
                        <h2>WhatsApp</h2>
                        <p>Contact us via WhatsApp for quick responses.</p>
                        <a href="https://wa.me/8857920044" target="_blank">Start Chat</a>
                    </div>
                    <div class="contact-method">
                        <img src="https://cdn4.iconfinder.com/data/icons/social-media-logos-6/512/112-gmail_email_mail-512.png" alt="Email">
                        <h2>Email</h2>
                        <p>Send us an email, and we'll get back to you as soon as possible.</p>
                        <a href="mailto:aakankshapawashe@gmail.com">Send Email</a>
                    </div>
                </main>
            </div>
        </div>
    </section>


    <?php include 'partials/_footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"
        integrity="sha384-fbbOQedDUMZZ5KreZpsbe1LCZPVmfTnH7ois6mU1QK+m14rQ1l2bGBq41eYeM/fS"
        crossorigin="anonymous"></script>
</body>

</html>