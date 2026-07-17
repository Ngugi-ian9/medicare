<?php
$page_title = 'Health Blog - iCare Hospital';
include 'header.php';
?>
<section class="page-header">
    <div class="container">
        <h1>Health Blog</h1>
        <p>Tips, news, and updates from our experts</p>
    </div>
</section>
<section class="blog-full">
    <div class="container">
        <div class="blog-grid-full">
            <article class="blog-post">
                <img src="images/blog1.jpg" alt="Heart Health" />
                <div class="blog-post-content">
                    <span class="blog-category">Cardiology</span>
                    <h2>10 Tips for a Healthy Heart</h2>
                    <p class="blog-date"><i class="fas fa-calendar"></i> January 15, 2026</p>
                    <p>Learn how to keep your heart strong with these simple lifestyle changes.</p>
                    <a href="blog-post.php?id=1" class="btn-secondary">Read More</a>
                </div>
            </article>
            <article class="blog-post">
                <img src="images/blog2.jpg" alt="Mental Health" />
                <div class="blog-post-content">
                    <span class="blog-category">Neurology</span>
                    <h2>Understanding Mental Health</h2>
                    <p class="blog-date"><i class="fas fa-calendar"></i> January 10, 2026</p>
                    <p>Breaking the stigma and understanding the importance of mental wellness.</p>
                    <a href="blog-post.php?id=2" class="btn-secondary">Read More</a>
                </div>
            </article>
            <article class="blog-post">
                <img src="images/blog3.jpg" alt="Child Health" />
                <div class="blog-post-content">
                    <span class="blog-category">Pediatrics</span>
                    <h2>Children's Health Guide</h2>
                    <p class="blog-date"><i class="fas fa-calendar"></i> January 5, 2026</p>
                    <p>Essential tips for keeping your children healthy and happy.</p>
                    <a href="blog-post.php?id=3" class="btn-secondary">Read More</a>
                </div>
            </article>
        </div>
    </div>
</section>
<?php include 'footer.php'; ?>
