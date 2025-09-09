<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePlate - Home-made food delivery system</title>
    <link rel="stylesheet" href="./assets/css/styles.css">
    <link rel="stylesheet" href="./assets/css/nav.css">
</head>
<body>
    <div class="main">
        
        <?php
        include './includes/components/navbar.php';
        ?>

        <div class="hero">
            
            <div class="overlay"></div>
            <div class="hero-title"><h2>Real Home, Real Food, Real Close.</h2></div>
            <div class="hero-desc">Discover homemade meals from talented cooks in your neighborhood. 
                Order authentic home-cooked food delivered to your door </div>
            <form class="hero-search" method="get" action="meals/explore">
                <input type="text" class="hero-input" placeholder="Enter your delivery location" name="location">
                <input type="submit" class="hero-btn" value="Browse Meals"/>
            </form>
        </div>

        <div class="landing-cards">
            <div class="card">
                <div class="overlay"></div>

                <h4><b>Browse Our Meals</b></h4>
            </div>
            <div class="card">
                <div class="overlay"></div>
                <h4><b>Become a Chef</b></h4>
            </div>
            <div class="card">
                <div class="overlay"></div>
                <h4><b>Drive With HomePlate</b></h4>
            </div>
        </div>

        <div class="slides">
            <div class="slide active">
                <div class="slide-title"><h4><b>How It Works</b></h4></div>
                <div class="slide-title-2"><h2>We Picked The Best Local Chefs</h2></div>
                <div class="slide-title-3"><h4>Our team finds the finest local cooks to deliver quality, homemade meals
                    packed with flavor and freshness</h4></div>
            </div>

            <div class="slide">
                <div class="slide-title"><h4><b>How It Works</b></h4></div>
                <div class="slide-title-2"><h2>Fresh, Fast, 
                    and Full of Flavor</h2></div>
                <div class="slide-title-3"><h4>Sit back and relax while your meal makes its way to you. Quick delivery means you enjoy warm, homemade goodness without the wait.</h4></div>
            </div>
           
            <div class="slide">
                <div class="slide-title"><h4><b>How It Works</b></h4></div>
                <div class="slide-title-2"><h2>Find the taste of home just around the corner</h2></div>
                <div class="slide-title-3"><h4>Use our smart filters to explore delicious meals cooked in nearby kitchens. Choose by cuisine, taste, or dietary needs — home-style cooking made for you.</h4></div>
            </div>

            <div class="slider-dots">
                <span class="dot active" onclick="currentSlide(1)"></span>
                <span class="dot" onclick="currentSlide(2)"></span>
                <span class="dot" onclick="currentSlide(3)"></span>
            </div>
            
        </div>

        <div class="cta">
            <h3>Making every meal feel like home</h3>
            <h4>Every plate we serve is a warm hug in the form of food with locally sourced ingredients and recipes 
                crafted with care.  we bring the comforting flavors of home to your table.</h4>
            <div class="cta-btn-section">
                <button class="cta-btn btn-black">Order your first meal</button>
                <button class="cta-btn btn-primary">Learn About Cooking With Us</button>
            </div>
        </div>

    <?php
    include './includes/components/footer.php';
    ?>
       

    </div>
    <script>
        let currentSlideIndex = 0;
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.dot');
        
        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));
            
            slides[index].classList.add('active');
            dots[index].classList.add('active');
        }
        
        function nextSlide() {
            currentSlideIndex = (currentSlideIndex + 1) % slides.length;
            showSlide(currentSlideIndex);
        }
        
        function prevSlide() {
            currentSlideIndex = (currentSlideIndex - 1 + slides.length) % slides.length;
            showSlide(currentSlideIndex);
        }
        
        function currentSlide(index) {
            currentSlideIndex = index - 1;
            showSlide(currentSlideIndex);
        }
        
        setInterval(nextSlide, 5000);
        </script>
</body>
</html>