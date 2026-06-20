<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'includes/header.php';
?>

<div class="hero"
    style="background: linear-gradient(rgba(15, 118, 110, 0.9), rgba(13, 148, 136, 0.8)), url('/CareLink/assets/images/hero-bg.jpg') center/cover; color: white; padding: 4rem 1rem; text-align: center; border-radius: var(--border-radius); margin-bottom: 3rem;">
    <h1 style="font-size: 3rem; margin-bottom: 1rem;">About CARELINK</h1>
    <p style="font-size: 1.25rem; max-width: 800px; margin: 0 auto;">Bridging the gap between food waste and hunger.
        Learn more about our mission and vision.</p>
</div>

<div class="container mb-4">
    <div class="grid grid-cols-2" style="align-items: center; gap: 3rem;">
        <div>
            <h2 class="mb-2" style="color: var(--primary-dark);">Our Mission</h2>
            <p style="margin-bottom: 1.5rem; color: #475569; font-size: 1.1rem; line-height: 1.8;">
                At CARELINK, we believe that no food should go to waste while millions are starving or in need. Our
                platform leverages technology to connect food donors - such as hotels, restaurants, and individuals -
                directly with those who genuinely need it, like orphanages and care homes.
            </p>
            <p style="color: #475569; font-size: 1.1rem; line-height: 1.8;">
                By optimizing the distribution process with quick connections, filtering, and real-time requests, we
                help facilitate secure and fast food delivery, reducing waste while spreading happiness.
            </p>
        </div>
        <div
            style="background-color: var(--light-bg); padding: 3rem; border-radius: var(--border-radius); border: 1px solid var(--border-color); text-align: center;">
            <div style="font-size: 4rem; color: var(--primary-color); margin-bottom: 1rem;">&#10084;</div>
            <h3 style="font-size: 2rem; color: var(--text-color);">Spread Love,<br>Not Waste.</h3>
        </div>
    </div>
</div>

<div class="container mb-4 text-center"
    style="background-color: #f8fafc; padding: 3rem; border-radius: var(--border-radius);">
    <h2 class="mb-3" style="color: var(--primary-dark);">How It Works</h2>
    <div class="grid grid-cols-3 text-center">
        <div>
            <div
                style="width: 60px; height: 60px; background-color: var(--primary-color); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1.5rem auto; font-weight: bold;">
                1</div>
            <h3 class="mb-1">Register</h3>
            <p style="color: #64748b;">Sign up securely as a donor to give food, or as an orphanage/care home to
                receive.</p>
        </div>
        <div>
            <div
                style="width: 60px; height: 60px; background-color: var(--primary-color); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1.5rem auto; font-weight: bold;">
                2</div>
            <h3 class="mb-1">Connect</h3>
            <p style="color: #64748b;">Donors post food details, or browse direct requests from verified care homes.</p>
        </div>
        <div>
            <div
                style="width: 60px; height: 60px; background-color: var(--primary-color); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1.5rem auto; font-weight: bold;">
                3</div>
            <h3 class="mb-1">Collect</h3>
            <p style="color: #64748b;">Receivers accept donations and pick them up before expiry time. Everyone
                benefits.</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>