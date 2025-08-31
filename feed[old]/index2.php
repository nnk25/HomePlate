<?php
    include '../includes/Database.php';
    $db = new Database();
    $sql = "SELECT * FROM users WHERE email =: email and location =: city";
    $param = ["email" => "gfg@email.com", "city" => "colombo"];
    $result = $db->runQuery($sql, $param);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePlate-browse</title>
    <link rel="stylesheet" href="../assets/css/vars.css">
    <!--<link rel="stylesheet" href="../assets/css/styles3.css">-->
    <link rel="stylesheet" href="../assets/css/browse-meals.css">
</head>
<body>
    <div class="meal-browse-body">
        <?php include '../includes/components/searchnav.php' ?>
        <div class="meal-categories">
            <div class="navigate"><img src="../assets/img/Customer/index page/arrow-back.png" alt="navigate-left" class="navigate-icon"></div>
            <div class="category">
                <div class="meal-category">
                    <div class="meal-icon">
                        <img src="../assets/img/Customer/index page/main-meal.png" alt="Main meals" class="meal-icon-icon">
                    </div>
                    <div class="category-name">
                        <p class="category-name--">Main meals</p>
                    </div>
                </div>
                <div class="meal-category">
                    <div class="meal-icon">
                        <img src="../assets/img/Customer/index page/bread-items.png" alt="Main meals" class="meal-icon-icon">
                    </div>
                    <div class="category-name">
                        <p class="category-name--">Breads</p>
                    </div>
                </div>
                <div class="meal-category">
                    <div class="meal-icon">
                        <img src="../assets/img/Customer/index page/tea-time.png" alt="Main meals" class="meal-icon-icon">
                    </div>
                    <div class="category-name">
                        <p class="category-name--">Tea time</p>
                    </div>
                </div>
                <div class="meal-category">
                    <div class="meal-icon">
                        <img src="../assets/img/Customer/index page/dessert.png" alt="Main meals" class="meal-icon-icon">
                    </div>
                    <div class="category-name">
                        <p class="category-name--">Desserts</p>
                    </div>
                </div>
                <div class="meal-category">
                    <div class="meal-icon">
                        <img src="../assets/img/Customer/index page/sweets.png" alt="Main meals" class="meal-icon-icon">
                    </div>
                    <div class="category-name">
                        <p class="category-name--">Sweets</p>
                    </div>
                </div>
            </div>
            <div class="navigate"><img src="../assets/img/Customer/index page/forward-arrow.png" alt="navigate-right" class="navigate-icon"></div>
        </div>
        <div class="filters">
            <div class="delivery-filter">
                <button type="button" class="delivery">Delivery</button>
                <button type="button" class="pickup">Pick up</button>
            </div>
        </div>
        <div class="notice-board">
            <div class="note">
                <div class="note-title"><p class="note-title-title">Taste Home <br>Today</p></div>
                <div class="note-subnote"><p class="note-subnote-subnote">Bringing the flavors of your best neighborhood's best home cooks, fresh and full of love.</p></div>
            </div>
            <div class="offers">
                <div class="offer-1">
                    <h3 class="offer-1-note">Flat 10% off every Friday to Sunday</h3>
                    <img src="../assets/img/Customer/index page/discount.png" alt="Discount-image">
                </div>
                <div class="offer-2">
                    <h3 class="offer-2-note">Get 40% offer for your first 2 orders above Rs.1000</h3>
                    <button type="button" class="offer-code">Use code #34jj53lls</button>
                    <img src="../assets/img/Customer/index page/offer-giftbox.png" alt="gift-box">
                </div>
            </div>
        </div>
        <div class="meals-feed">
            <div class="feed">
                <div class="feed-titile">
                    <h4 class="feed-title-title">Today's pick</h4>
                </div>
                <div class="meal-cards">
                    <div class="meal-cards-card">
                        <div class="meal-cards-card-img">
                            <img src="../assets/img/Customer/index page/meal-card-img.jpg" alt="Meal">
                        </div>
                        <div class="card-description">
                            <div class="meal-title">
                                <h5 class="meal-title-name">Chicken Biriyani</h5>
                                <div class="meal-title-rating"><h5 class="meal-title-rating-rating">(<img src="../assets/img/Customer/index page/rating-star.png" alt="star">4.4)</h5></div>
                            </div>
                            <div class="meal-description">
                                <p class="meal-description-descriptioin">Chiken Biriyani, made with special recipe with gravi</p>
                            </div>
                            <div class="chef-profile-addmeal">
                                <div class="chef-profile">
                                    <div class="chef-profile-profilepicture"><img src="../assets/img/Customer/index page/chef.jpg" alt="chef's profle image"></div>
                                    <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">Chef. Niggar</h6></div>
                                </div>
                                <div class="add-meal">
                                    <button type="button" class="add-meal-button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="meal-cards-card">
                        <div class="meal-cards-card-img">
                            <img src="../assets/img/Customer/index page/meal-card-img.jpg" alt="Meal">
                        </div>
                        <div class="card-description">
                            <div class="meal-title">
                                <h5 class="meal-title-name">Chicken Biriyani</h5>
                                <div class="meal-title-rating"><h5 class="meal-title-rating-rating">(<img src="../assets/img/Customer/index page/rating-star.png" alt="star">4.4)</h5></div>
                            </div>
                            <div class="meal-description">
                                <p class="meal-description-descriptioin">Chiken Biriyani, made with special recipe with gravi</p>
                            </div>
                            <div class="chef-profile-addmeal">
                                <div class="chef-profile">
                                    <div class="chef-profile-profilepicture"><img src="../assets/img/Customer/index page/chef.jpg" alt="chef's profle image"></div>
                                    <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">Chef. Niggar</h6></div>
                                </div>
                                <div class="add-meal">
                                    <button type="button" class="add-meal-button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="meal-cards-card">
                        <div class="meal-cards-card-img">
                            <img src="../assets/img/Customer/index page/meal-card-img.jpg" alt="Meal">
                        </div>
                        <div class="card-description">
                            <div class="meal-title">
                                <h5 class="meal-title-name">Chicken Biriyani</h5>
                                <div class="meal-title-rating"><h5 class="meal-title-rating-rating">(<img src="../assets/img/Customer/index page/rating-star.png" alt="star">4.4)</h5></div>
                            </div>
                            <div class="meal-description">
                                <p class="meal-description-descriptioin">Chiken Biriyani, made with special recipe with gravi</p>
                            </div>
                            <div class="chef-profile-addmeal">
                                <div class="chef-profile">
                                    <div class="chef-profile-profilepicture"><img src="../assets/img/Customer/index page/chef.jpg" alt="chef's profle image"></div>
                                    <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">Chef. Niggar</h6></div>
                                </div>
                                <div class="add-meal">
                                    <button type="button" class="add-meal-button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="meal-cards-card">
                        <div class="meal-cards-card-img">
                            <img src="../assets/img/Customer/index page/meal-card-img.jpg" alt="Meal">
                        </div>
                        <div class="card-description">
                            <div class="meal-title">
                                <h5 class="meal-title-name">Chicken Biriyani</h5>
                                <div class="meal-title-rating"><h5 class="meal-title-rating-rating">(<img src="../assets/img/Customer/index page/rating-star.png" alt="star">4.4)</h5></div>
                            </div>
                            <div class="meal-description">
                                <p class="meal-description-descriptioin">Chiken Biriyani, made with special recipe with gravi</p>
                            </div>
                            <div class="chef-profile-addmeal">
                                <div class="chef-profile">
                                    <div class="chef-profile-profilepicture"><img src="../assets/img/Customer/index page/chef.jpg" alt="chef's profle image"></div>
                                    <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">Chef. Niggar</h6></div>
                                </div>
                                <div class="add-meal">
                                    <button type="button" class="add-meal-button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="feed">
                <div class="feed-titile">
                    <h4 class="feed-title-title">Today's pick</h4>
                </div>
                <div class="meal-cards">
                    <div class="meal-cards-card">
                        <div class="meal-cards-card-img">
                            <img src="../assets/img/Customer/index page/meal-card-img.jpg" alt="Meal">
                        </div>
                        <div class="card-description">
                            <div class="meal-title">
                                <h5 class="meal-title-name">Chicken Biriyani</h5>
                                <div class="meal-title-rating"><h5 class="meal-title-rating-rating">(<img src="../assets/img/Customer/index page/rating-star.png" alt="star">4.4)</h5></div>
                            </div>
                            <div class="meal-description">
                                <p class="meal-description-descriptioin">Chiken Biriyani, made with special recipe with gravi</p>
                            </div>
                            <div class="chef-profile-addmeal">
                                <div class="chef-profile">
                                    <div class="chef-profile-profilepicture"><img src="../assets/img/Customer/index page/chef.jpg" alt="chef's profle image"></div>
                                    <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">Chef. Niggar</h6></div>
                                </div>
                                <div class="add-meal">
                                    <button type="button" class="add-meal-button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="meal-cards-card">
                        <div class="meal-cards-card-img">
                            <img src="../assets/img/Customer/index page/meal-card-img.jpg" alt="Meal">
                        </div>
                        <div class="card-description">
                            <div class="meal-title">
                                <h5 class="meal-title-name">Chicken Biriyani</h5>
                                <div class="meal-title-rating"><h5 class="meal-title-rating-rating">(<img src="../assets/img/Customer/index page/rating-star.png" alt="star">4.4)</h5></div>
                            </div>
                            <div class="meal-description">
                                <p class="meal-description-descriptioin">Chiken Biriyani, made with special recipe with gravi</p>
                            </div>
                            <div class="chef-profile-addmeal">
                                <div class="chef-profile">
                                    <div class="chef-profile-profilepicture"><img src="../assets/img/Customer/index page/chef.jpg" alt="chef's profle image"></div>
                                    <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">Chef. Niggar</h6></div>
                                </div>
                                <div class="add-meal">
                                    <button type="button" class="add-meal-button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="meal-cards-card">
                        <div class="meal-cards-card-img">
                            <img src="../assets/img/Customer/index page/meal-card-img.jpg" alt="Meal">
                        </div>
                        <div class="card-description">
                            <div class="meal-title">
                                <h5 class="meal-title-name">Chicken Biriyani</h5>
                                <div class="meal-title-rating"><h5 class="meal-title-rating-rating">(<img src="../assets/img/Customer/index page/rating-star.png" alt="star">4.4)</h5></div>
                            </div>
                            <div class="meal-description">
                                <p class="meal-description-descriptioin">Chiken Biriyani, made with special recipe with gravi</p>
                            </div>
                            <div class="chef-profile-addmeal">
                                <div class="chef-profile">
                                    <div class="chef-profile-profilepicture"><img src="../assets/img/Customer/index page/chef.jpg" alt="chef's profle image"></div>
                                    <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">Chef. Niggar</h6></div>
                                </div>
                                <div class="add-meal">
                                    <button type="button" class="add-meal-button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="meal-cards-card">
                        <div class="meal-cards-card-img">
                            <img src="../assets/img/Customer/index page/meal-card-img.jpg" alt="Meal">
                        </div>
                        <div class="card-description">
                            <div class="meal-title">
                                <h5 class="meal-title-name">Chicken Biriyani</h5>
                                <div class="meal-title-rating"><h5 class="meal-title-rating-rating">(<img src="../assets/img/Customer/index page/rating-star.png" alt="star">4.4)</h5></div>
                            </div>
                            <div class="meal-description">
                                <p class="meal-description-descriptioin">Chiken Biriyani, made with special recipe with gravi</p>
                            </div>
                            <div class="chef-profile-addmeal">
                                <div class="chef-profile">
                                    <div class="chef-profile-profilepicture"><img src="../assets/img/Customer/index page/chef.jpg" alt="chef's profle image"></div>
                                    <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">Chef. Niggar</h6></div>
                                </div>
                                <div class="add-meal">
                                    <button type="button" class="add-meal-button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="chefs-feed">
            <div class="chefs-profiles">
                <div class="profiles-title"><h3 class="profiles-title-title">Top Chefs Near Me</h3></div>
                <div class="profiles-feed">
                    <div class="nav-profiles"></div>
                    <div class="chefs-profiles-profiles">
                        <div class="chef-profile">
                            <div class="chef-profile-image"><img src="../assets/img/Customer/index page/chef.jpg" alt="Chef profile image"></div>
                            <div class="chef-profile-name"><h5 class="chef-profile-name-name">Chef. Niggar John</h5></div>
                            <div class="chef-profile-rating"><img src="../assets/img/Customer/index page/rating-star.png" alt="Star"><h6 class="chef-profile-rating-rating">4.7(100+)</h6></div>
                            <div class="check-chef-profile"><button type="button" class="check-chef-profile-check"><p>See Profile</p></button></div>
                        </div>
                        <div class="chef-profile">
                            <div class="chef-profile-image"><img src="../assets/img/Customer/index page/chef.jpg" alt="Chef profile image"></div>
                            <div class="chef-profile-name"><h5 class="chef-profile-name-name">Chef. Niggar John</h5></div>
                            <div class="chef-profile-rating"><img src="../assets/img/Customer/index page/rating-star.png" alt="Star"><h6 class="chef-profile-rating-rating">4.7(100+)</h6></div>
                            <div class="check-chef-profile"><button type="button" class="check-chef-profile-check"><p>See Profile</p></button></div>
                        </div>
                        <div class="chef-profile">
                            <div class="chef-profile-image"><img src="../assets/img/Customer/index page/chef.jpg" alt="Chef profile image"></div>
                            <div class="chef-profile-name"><h5 class="chef-profile-name-name">Chef. Niggar John</h5></div>
                            <div class="chef-profile-rating"><img src="../assets/img/Customer/index page/rating-star.png" alt="Star"><h6 class="chef-profile-rating-rating">4.7(100+)</h6></div>
                            <div class="check-chef-profile"><button type="button" class="check-chef-profile-check"><p>See Profile</p></button></div>
                        </div>
                        <div class="chef-profile">
                            <div class="chef-profile-image"><img src="../assets/img/Customer/index page/chef.jpg" alt="Chef profile image"></div>
                            <div class="chef-profile-name"><h5 class="chef-profile-name-name">Chef. Niggar John</h5></div>
                            <div class="chef-profile-rating"><img src="../assets/img/Customer/index page/rating-star.png" alt="Star"><h6 class="chef-profile-rating-rating">4.7(100+)</h6></div>
                            <div class="check-chef-profile"><button type="button" class="check-chef-profile-check"><p>See Profile</p></button></div>
                        </div>
                        <div class="chef-profile">
                            <div class="chef-profile-image"><img src="../assets/img/Customer/index page/chef.jpg" alt="Chef profile image"></div>
                            <div class="chef-profile-name"><h5 class="chef-profile-name-name">Chef. Niggar John</h5></div>
                            <div class="chef-profile-rating"><img src="../assets/img/Customer/index page/rating-star.png" alt="Star"><h6 class="chef-profile-rating-rating">4.7(100+)</h6></div>
                            <div class="check-chef-profile"><button type="button" class="check-chef-profile-check"><p>See Profile</p></button></div>
                        </div>
                    </div>
                    <div class="nav-profiles"></div>
                </div>
            </div>
        </div>
        <div class="meals-feed">
            <div class="feed">
                <div class="feed-titile">
                    <h4 class="feed-title-title">Today's pick</h4>
                </div>
                <div class="meal-cards">
                    <div class="meal-cards-card">
                        <div class="meal-cards-card-img">
                            <img src="../assets/img/Customer/index page/meal-card-img.jpg" alt="Meal">
                        </div>
                        <div class="card-description">
                            <div class="meal-title">
                                <h5 class="meal-title-name">Chicken Biriyani</h5>
                                <div class="meal-title-rating"><h5 class="meal-title-rating-rating">(<img src="../assets/img/Customer/index page/rating-star.png" alt="star">4.4)</h5></div>
                            </div>
                            <div class="meal-description">
                                <p class="meal-description-descriptioin">Chiken Biriyani, made with special recipe with gravi</p>
                            </div>
                            <div class="chef-profile-addmeal">
                                <div class="chef-profile">
                                    <div class="chef-profile-profilepicture"><img src="../assets/img/Customer/index page/chef.jpg" alt="chef's profle image"></div>
                                    <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">Chef. Niggar</h6></div>
                                </div>
                                <div class="add-meal">
                                    <button type="button" class="add-meal-button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="meal-cards-card">
                        <div class="meal-cards-card-img">
                            <img src="../assets/img/Customer/index page/meal-card-img.jpg" alt="Meal">
                        </div>
                        <div class="card-description">
                            <div class="meal-title">
                                <h5 class="meal-title-name">Chicken Biriyani</h5>
                                <div class="meal-title-rating"><h5 class="meal-title-rating-rating">(<img src="../assets/img/Customer/index page/rating-star.png" alt="star">4.4)</h5></div>
                            </div>
                            <div class="meal-description">
                                <p class="meal-description-descriptioin">Chiken Biriyani, made with special recipe with gravi</p>
                            </div>
                            <div class="chef-profile-addmeal">
                                <div class="chef-profile">
                                    <div class="chef-profile-profilepicture"><img src="../assets/img/Customer/index page/chef.jpg" alt="chef's profle image"></div>
                                    <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">Chef. Niggar</h6></div>
                                </div>
                                <div class="add-meal">
                                    <button type="button" class="add-meal-button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="meal-cards-card">
                        <div class="meal-cards-card-img">
                            <img src="../assets/img/Customer/index page/meal-card-img.jpg" alt="Meal">
                        </div>
                        <div class="card-description">
                            <div class="meal-title">
                                <h5 class="meal-title-name">Chicken Biriyani</h5>
                                <div class="meal-title-rating"><h5 class="meal-title-rating-rating">(<img src="../assets/img/Customer/index page/rating-star.png" alt="star">4.4)</h5></div>
                            </div>
                            <div class="meal-description">
                                <p class="meal-description-descriptioin">Chiken Biriyani, made with special recipe with gravi</p>
                            </div>
                            <div class="chef-profile-addmeal">
                                <div class="chef-profile">
                                    <div class="chef-profile-profilepicture"><img src="../assets/img/Customer/index page/chef.jpg" alt="chef's profle image"></div>
                                    <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">Chef. Niggar</h6></div>
                                </div>
                                <div class="add-meal">
                                    <button type="button" class="add-meal-button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="meal-cards-card">
                        <div class="meal-cards-card-img">
                            <img src="../assets/img/Customer/index page/meal-card-img.jpg" alt="Meal">
                        </div>
                        <div class="card-description">
                            <div class="meal-title">
                                <h5 class="meal-title-name">Chicken Biriyani</h5>
                                <div class="meal-title-rating"><h5 class="meal-title-rating-rating">(<img src="../assets/img/Customer/index page/rating-star.png" alt="star">4.4)</h5></div>
                            </div>
                            <div class="meal-description">
                                <p class="meal-description-descriptioin">Chiken Biriyani, made with special recipe with gravi</p>
                            </div>
                            <div class="chef-profile-addmeal">
                                <div class="chef-profile">
                                    <div class="chef-profile-profilepicture"><img src="../assets/img/Customer/index page/chef.jpg" alt="chef's profle image"></div>
                                    <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">Chef. Niggar</h6></div>
                                </div>
                                <div class="add-meal">
                                    <button type="button" class="add-meal-button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="feed">
                <div class="feed-titile">
                    <h4 class="feed-title-title">Today's pick</h4>
                </div>
                <div class="meal-cards">
                    <div class="meal-cards-card">
                        <div class="meal-cards-card-img">
                            <img src="../assets/img/Customer/index page/meal-card-img.jpg" alt="Meal">
                        </div>
                        <div class="card-description">
                            <div class="meal-title">
                                <h5 class="meal-title-name">Chicken Biriyani</h5>
                                <div class="meal-title-rating"><h5 class="meal-title-rating-rating">(<img src="../assets/img/Customer/index page/rating-star.png" alt="star">4.4)</h5></div>
                            </div>
                            <div class="meal-description">
                                <p class="meal-description-descriptioin">Chiken Biriyani, made with special recipe with gravi</p>
                            </div>
                            <div class="chef-profile-addmeal">
                                <div class="chef-profile">
                                    <div class="chef-profile-profilepicture"><img src="../assets/img/Customer/index page/chef.jpg" alt="chef's profle image"></div>
                                    <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">Chef. Niggar</h6></div>
                                </div>
                                <div class="add-meal">
                                    <button type="button" class="add-meal-button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="meal-cards-card">
                        <div class="meal-cards-card-img">
                            <img src="../assets/img/Customer/index page/meal-card-img.jpg" alt="Meal">
                        </div>
                        <div class="card-description">
                            <div class="meal-title">
                                <h5 class="meal-title-name">Chicken Biriyani</h5>
                                <div class="meal-title-rating"><h5 class="meal-title-rating-rating">(<img src="../assets/img/Customer/index page/rating-star.png" alt="star">4.4)</h5></div>
                            </div>
                            <div class="meal-description">
                                <p class="meal-description-descriptioin">Chiken Biriyani, made with special recipe with gravi</p>
                            </div>
                            <div class="chef-profile-addmeal">
                                <div class="chef-profile">
                                    <div class="chef-profile-profilepicture"><img src="../assets/img/Customer/index page/chef.jpg" alt="chef's profle image"></div>
                                    <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">Chef. Niggar</h6></div>
                                </div>
                                <div class="add-meal">
                                    <button type="button" class="add-meal-button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="meal-cards-card">
                        <div class="meal-cards-card-img">
                            <img src="../assets/img/Customer/index page/meal-card-img.jpg" alt="Meal">
                        </div>
                        <div class="card-description">
                            <div class="meal-title">
                                <h5 class="meal-title-name">Chicken Biriyani</h5>
                                <div class="meal-title-rating"><h5 class="meal-title-rating-rating">(<img src="../assets/img/Customer/index page/rating-star.png" alt="star">4.4)</h5></div>
                            </div>
                            <div class="meal-description">
                                <p class="meal-description-descriptioin">Chiken Biriyani, made with special recipe with gravi</p>
                            </div>
                            <div class="chef-profile-addmeal">
                                <div class="chef-profile">
                                    <div class="chef-profile-profilepicture"><img src="../assets/img/Customer/index page/chef.jpg" alt="chef's profle image"></div>
                                    <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">Chef. Niggar</h6></div>
                                </div>
                                <div class="add-meal">
                                    <button type="button" class="add-meal-button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="meal-cards-card">
                        <div class="meal-cards-card-img">
                            <img src="../assets/img/Customer/index page/meal-card-img.jpg" alt="Meal">
                        </div>
                        <div class="card-description">
                            <div class="meal-title">
                                <h5 class="meal-title-name">Chicken Biriyani</h5>
                                <div class="meal-title-rating"><h5 class="meal-title-rating-rating">(<img src="../assets/img/Customer/index page/rating-star.png" alt="star">4.4)</h5></div>
                            </div>
                            <div class="meal-description">
                                <p class="meal-description-descriptioin">Chiken Biriyani, made with special recipe with gravi</p>
                            </div>
                            <div class="chef-profile-addmeal">
                                <div class="chef-profile">
                                    <div class="chef-profile-profilepicture"><img src="../assets/img/Customer/index page/chef.jpg" alt="chef's profle image"></div>
                                    <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">Chef. Niggar</h6></div>
                                </div>
                                <div class="add-meal">
                                    <button type="button" class="add-meal-button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include '../includes/components/footer.php' ?>
    </div>
</body>
</html>