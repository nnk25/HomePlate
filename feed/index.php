<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>HomePlate</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Scrollbar styling */
    .scrollbar-hide::-webkit-scrollbar {
      display: none;
    }
    .scrollbar-hide {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }
    /* Custom radio button styling for Delivery / Pick Up */
    input[type="radio"] {
      display: none;
    }
    label.radio-label {
      cursor: pointer;
      padding: 0.5rem 1.5rem;
      border: 2px solid #ef4444; /* Tailwind red-500 */
      border-radius: 9999px;
      font-weight: 600;
      color: #ef4444;
      user-select: none;
      transition: all 0.2s ease;
      font-size: 0.9rem;
      display: inline-block;
      text-align: center;
    }
    input[type="radio"]:checked + label.radio-label {
      background-color: #ef4444;
      color: white;
    }
    /* Circle avatar for chefs */
    .chef-avatar {
      width: 64px;
      height: 64px;
      border-radius: 9999px;
      object-fit: cover;
      border: 2px solid #f87171; /* Tailwind red-400 */
    }
    /* Carousel arrows styling */
    .carousel-arrow {
      background: rgba(0,0,0,0.1);
      border-radius: 9999px;
      padding: 0.2rem 0.4rem;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    .carousel-arrow:hover {
      background: rgba(0,0,0,0.2);
    }
    /* Custom badge styles */
    .badge-1 {
      background: #fef3c7; /* yellow-100 */
      color: #b45309; /* yellow-700 */
      font-weight: 600;
      font-size: 0.7rem;
      border-radius: 9999px;
      padding: 0.08rem 0.4rem;
      display: inline-block;
      user-select: none;
    }
  </style>
</head>
<body class="bg-white text-gray-900 font-sans leading-normal selection:bg-red-300 selection:text-red-900">

<header class="sticky top-0 bg-white shadow z-30">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-16">
      <a href="#" class="flex items-center space-x-3">
        <img src="./logo.png" alt="HomePlate logo design with a stylized house and plate combined" class="h-9 w-auto object-contain" />
        <span class="text-lg font-bold select-none">HomePlate</span>
      </a>
      <form class="flex flex-1 max-w-xl mx-4 lg:mx-10" role="search" aria-label="Browse meals, foods & locations">
        <input 
          type="search" 
          name="search" 
          placeholder="Browse Meals, Foods & Locations..." 
          aria-label="Search Meals, Foods and Locations"
          class="rounded-l-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 w-full text-sm placeholder-gray-400" />
        <button type="submit" aria-label="Search" 
          class="bg-red-500 hover:bg-red-600 transition-colors text-white px-4 rounded-r-md text-sm font-semibold">
          Search
        </button>
      </form>
      <div class="flex items-center space-x-4">
        <button aria-label="View Cart" class="relative group focus:outline-none">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600 group-hover:text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m5-9v9m4-9v9m5-9l2 9"/></svg>
          <span class="absolute -top-1 -right-1 bg-red-600 text-white rounded-full text-xs px-1.5 font-bold select-none">2</span>
        </button>
        <button class="text-gray-700 hover:text-red-600 font-semibold text-sm px-3 py-1 rounded border border-gray-300 hover:border-red-600 transition" aria-label="Log in to your account">
          Log in
        </button>
        <button class="bg-red-500 hover:bg-red-600 text-white font-semibold text-sm px-4 py-1 rounded transition" aria-label="Sign up for HomePlate">
          Sign up
        </button>
      </div>
    </div>
  </div>
</header>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

  <!-- Categories Scroll -->
  <section aria-label="Food Categories" class="mb-8 relative">
    <div class="flex space-x-6 overflow-x-auto scrollbar-hide py-2">
      <button class="flex flex-col items-center space-y-1 focus:outline-none" aria-pressed="false" aria-label="Sweets and desserts category">
        <img src="https://placehold.co/48x48?text=🍰" alt="Illustration of sweets and desserts" class="w-12 h-12" />
        <span class="text-xs font-semibold select-none">Sweets</span>
      </button>
      <button class="flex flex-col items-center space-y-1 focus:outline-none" aria-pressed="false" aria-label="Fast food category">
        <img src="https://placehold.co/48x48?text=🍔" alt="Illustration of fast food hamburger and fries" class="w-12 h-12" />
        <span class="text-xs font-semibold select-none">Fast Food</span>
      </button>
      <button class="flex flex-col items-center space-y-1 focus:outline-none" aria-pressed="false" aria-label="Pizza category">
        <img src="https://placehold.co/48x48?text=🍕" alt="Illustration of a slice of pepperoni pizza" class="w-12 h-12" />
        <span class="text-xs font-semibold select-none">Pizza</span>
      </button>
      <button class="flex flex-col items-center space-y-1 focus:outline-none" aria-pressed="false" aria-label="Fruits category">
        <img src="https://placehold.co/48x48?text=🍎" alt="Illustration of fresh fruits including apples and bananas" class="w-12 h-12" />
        <span class="text-xs font-semibold select-none">Fruits</span>
      </button>
      <button class="flex flex-col items-center space-y-1 focus:outline-none" aria-pressed="false" aria-label="Chicken category">
        <img src="https://placehold.co/48x48?text=🍗" alt="Illustration of chicken leg" class="w-12 h-12" />
        <span class="text-xs font-semibold select-none">Chicken</span>
      </button>
      <button class="flex flex-col items-center space-y-1 focus:outline-none" aria-pressed="false" aria-label="Fish category">
        <img src="https://placehold.co/48x48?text=🐟" alt="Illustration of a fish" class="w-12 h-12" />
        <span class="text-xs font-semibold select-none">Fish</span>
      </button>
      <button class="flex flex-col items-center space-y-1 focus:outline-none" aria-pressed="false" aria-label="Burger category">
        <img src="https://placehold.co/48x48?text=🍔" alt="Illustration of a hamburger" class="w-12 h-12" />
        <span class="text-xs font-semibold select-none">Burger</span>
      </button>
      <button class="flex flex-col items-center space-y-1 focus:outline-none" aria-pressed="false" aria-label="Drinks category">
        <img src="https://placehold.co/48x48?text=🧃" alt="Illustration of a juice box" class="w-12 h-12" />
        <span class="text-xs font-semibold select-none">Drinks</span>
      </button>
    </div>
  </section>

  <!-- Pickup or Delivery Toggle -->
  <section 
    class="flex items-center justify-start space-x-6 mb-6" 
    role="radiogroup" 
    aria-label="Select delivery or pick up option"
  >
    <input type="radio" id="delivery" name="pickup-delivery" checked />
    <label for="delivery" class="radio-label">Delivery</label>

    <input type="radio" id="pickup" name="pickup-delivery"/>
    <label for="pickup" class="radio-label">Pick up</label>
  </section>

  <!-- Hero Promo Section -->
  <section class="flex flex-wrap gap-4 mb-12" aria-label="Promotional offers">
    <article class="bg-red-100 rounded-lg p-6 flex-1 min-w-[260px]" aria-label="25 percent off every Friday to Sunday">
      <h3 class="font-bold text-lg mb-2">Flat 20% off every Friday to Sunday.</h3>
      <p class="text-gray-600 text-sm">Bring your friends to your local neighborhood's favorite meals, fast and on time.</p>
    </article>
    <article class="bg-green-100 rounded-lg p-6 flex-1 min-w-[260px]" aria-label="Get 40% off your first 2 orders above Rs. 1000. Use code HOME40">
      <h3 class="font-bold text-lg mb-2">Get 40% off for your first 2 orders above Rs. 1000</h3>
      <button class="bg-green-400 hover:bg-green-500 transition text-white py-1 px-4 rounded text-sm font-semibold" aria-label="Use promo code HOME40">
        Use code: HOME40
      </button>
    </article>
  </section>

  <!-- Featured Meals Near Me Section -->
  <section aria-labelledby="featured-meals-title" class="mb-12">
    <h2 id="featured-meals-title" class="font-bold text-2xl mb-4">Featured Meals Near Me</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
      <article aria-label="Meal: Grandma's Plate, Rs. 350" class="group rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition relative cursor-pointer">
        <img src="https://placehold.co/400x280?text=Grandma's+Plate" alt="Grandma's Plate with rice, vegetable curry, and salad arranged on a white plate" class="w-full h-48 object-cover" />
        <div class="p-4 bg-white">
          <h3 class="text-lg font-semibold mb-1">Grandma's Plate</h3>
          <p class="text-red-600 font-bold">Rs. 350</p>
        </div>
      </article>

      <article aria-label="Meal: Meat & Curry, Rs. 320" class="group rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition relative cursor-pointer">
        <img src="https://placehold.co/400x280?text=Meat+%26+Curry" alt="Spicy meat curry with rice and side salad on a white plate" class="w-full h-48 object-cover" />
        <div class="p-4 bg-white">
          <h3 class="text-lg font-semibold mb-1">Meat &amp; Curry</h3>
          <p class="text-red-600 font-bold">Rs. 320</p>
        </div>
      </article>

      <article aria-label="Meal: Idlis & Sambar, Rs. 150" class="group rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition relative cursor-pointer">
        <img src="https://placehold.co/400x280?text=Idlis+%26+Sambar" alt="Plate of white idlis with a bowl of sambar and chutney on the side" class="w-full h-48 object-cover" />
        <div class="p-4 bg-white">
          <h3 class="text-lg font-semibold mb-1">Idlis &amp; Sambar</h3>
          <p class="text-red-600 font-bold">Rs. 150</p>
        </div>
      </article>

      <article aria-label="Meal: Meat Curry, Rs. 320" class="group rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition relative cursor-pointer">
        <img src="https://placehold.co/400x280?text=Meat+Curry" alt="Close-up of a rich meat curry with spices, served in a bowl" class="w-full h-48 object-cover" />
        <div class="p-4 bg-white">
          <h3 class="text-lg font-semibold mb-1">Meat Curry</h3>
          <p class="text-red-600 font-bold">Rs. 320</p>
        </div>
      </article>
    </div>
  </section>

  <!-- Featured Meals Near Me Duplicate -->
  <section aria-labelledby="featured-meals-2-title" class="mb-12">
    <h2 id="featured-meals-2-title" class="font-bold text-2xl mb-4">Featured Meals Near Me</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
      <!-- Reusing same cards as above -->
      <article aria-label="Meal: Grandma's Plate, Rs. 350" class="group rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition relative cursor-pointer">
        <img src="https://placehold.co/400x280?text=Grandma's+Plate" alt="Grandma's Plate with rice, vegetable curry, and salad arranged on a white plate" class="w-full h-48 object-cover" />
        <div class="p-4 bg-white">
          <h3 class="text-lg font-semibold mb-1">Grandma's Plate</h3>
          <p class="text-red-600 font-bold">Rs. 350</p>
        </div>
      </article>

      <article aria-label="Meal: Meat & Curry, Rs. 320" class="group rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition relative cursor-pointer">
        <img src="https://placehold.co/400x280?text=Meat+%26+Curry" alt="Spicy meat curry with rice and side salad on a white plate" class="w-full h-48 object-cover" />
        <div class="p-4 bg-white">
          <h3 class="text-lg font-semibold mb-1">Meat &amp; Curry</h3>
          <p class="text-red-600 font-bold">Rs. 320</p>
        </div>
      </article>

      <article aria-label="Meal: Idlis & Sambar, Rs. 150" class="group rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition relative cursor-pointer">
        <img src="https://placehold.co/400x280?text=Idlis+%26+Sambar" alt="Plate of white idlis with a bowl of sambar and chutney on the side" class="w-full h-48 object-cover" />
        <div class="p-4 bg-white">
          <h3 class="text-lg font-semibold mb-1">Idlis &amp; Sambar</h3>
          <p class="text-red-600 font-bold">Rs. 150</p>
        </div>
      </article>

      <article aria-label="Meal: Meat Curry, Rs. 320" class="group rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition relative cursor-pointer">
        <img src="https://placehold.co/400x280?text=Meat+Curry" alt="Close-up of a rich meat curry with spices, served in a bowl" class="w-full h-48 object-cover" />
        <div class="p-4 bg-white">
          <h3 class="text-lg font-semibold mb-1">Meat Curry</h3>
          <p class="text-red-600 font-bold">Rs. 320</p>
        </div>
      </article>
    </div>
  </section>

  <!-- Top Chefs Near Me with horizontal scroll -->
  <section aria-labelledby="top-chefs-title" class="mb-12">
    <h2 id="top-chefs-title" class="font-bold text-2xl mb-6">Top Chefs Near Me</h2>
    <div class="flex space-x-6 overflow-x-auto pb-2 scrollbar-hide">
      <!-- Chef Card 1 -->
      <article class="text-center" style="min-width: 120px;">
        <img src="https://placehold.co/96x96?text=Chef+1" alt="Portrait of chef Radeesh Migannaga smiling and wearing a chef's hat, with 4.7 stars rating and 350 deliveries" class="chef-avatar mx-auto mb-2" />
        <div class="font-semibold text-sm mb-1">Radeesh Migannaga</div>
        <div class="text-xs text-gray-600 mb-1">4.7 (350+)</div>
        <button class="bg-red-500 hover:bg-red-600 text-white text-xs py-1 px-3 rounded transition w-full" aria-label="View profile of Radeesh Migannaga">See profile</button>
      </article>
      <!-- Chef Card 2 -->
      <article class="text-center" style="min-width: 120px;">
        <img src="https://placehold.co/96x96?text=Chef+2" alt="Portrait of chef Chathuri Kodikara with a warm smile and chef's attire, 4.5 stars rating and 380 deliveries" class="chef-avatar mx-auto mb-2" />
        <div class="font-semibold text-sm mb-1">Chathuri Kodikara</div>
        <div class="text-xs text-gray-600 mb-1">4.5 (380+)</div>
        <button class="bg-red-500 hover:bg-red-600 text-white text-xs py-1 px-3 rounded transition w-full" aria-label="View profile of Chathuri Kodikara">See profile</button>
      </article>
      <!-- Chef Card 3 -->
      <article class="text-center" style="min-width: 120px;">
        <img src="https://placehold.co/96x96?text=Chef+3" alt="Portrait of chef Nihal Rajapakse wearing chef uniform, 4.7 stars rating and 410 deliveries" class="chef-avatar mx-auto mb-2" />
        <div class="font-semibold text-sm mb-1">Nihal Rajapakse</div>
        <div class="text-xs text-gray-600 mb-1">4.7 (410+)</div>
        <button class="bg-red-500 hover:bg-red-600 text-white text-xs py-1 px-3 rounded transition w-full" aria-label="View profile of Nihal Rajapakse">See profile</button>
      </article>
      <!-- Chef Card 4 -->
      <article class="text-center" style="min-width: 120px;">
        <img src="https://placehold.co/96x96?text=Chef+4" alt="Portrait of chef Kasun Gammangolla cheerful and in chef hat, 4.8 stars rating and 380 deliveries" class="chef-avatar mx-auto mb-2" />
        <div class="font-semibold text-sm mb-1">Kasun Gammangolla</div>
        <div class="text-xs text-gray-600 mb-1">4.8 (380+)</div>
        <button class="bg-red-500 hover:bg-red-600 text-white text-xs py-1 px-3 rounded transition w-full" aria-label="View profile of Kasun Gammangolla">See profile</button>
      </article>
    </div>
  </section>

  <!-- Italian Corner Section -->
  <section aria-labelledby="italian-corner-title" class="mb-12">
    <h2 id="italian-corner-title" class="font-bold text-2xl mb-4">Italian Corner</h2>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
      <article aria-label="Meal: Delicacy Margherita Pizza, Rs. 800" class="rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md relative cursor-pointer">
        <img src="https://placehold.co/400x280?text=Margherita+Pizza" alt="Delicious Italian Margherita pizza with fresh basil and melted cheese on a rustic plate" class="w-full h-48 object-cover" />
        <div class="p-4 bg-white">
          <h3 class="font-semibold text-lg mb-1">Delicacy Margherita Pizza</h3>
          <p class="text-red-600 font-bold">Rs. 800</p>
          <div class="flex items-center text-yellow-400">
            <span aria-label="4.9 stars rating">★ 4.9</span>
          </div>
        </div>
      </article>

      <article aria-label="Meal: Neapolitan Pizza, Rs. 1200" class="rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md relative cursor-pointer">
        <img src="https://placehold.co/400x280?text=Neapolitan+Pizza" alt="Classic Italian Neapolitan pizza with tomato and mozzarella on wooden board" class="w-full h-48 object-cover" />
        <div class="p-4 bg-white">
          <h3 class="font-semibold text-lg mb-1">Neapolitan Pizza</h3>
          <p class="text-red-600 font-bold">Rs. 1200</p>
          <div class="flex items-center text-yellow-400">
            <span aria-label="4.5 stars rating">★ 4.5</span>
          </div>
        </div>
      </article>

      <article aria-label="Meal: Chicken Vesuvio, Rs. 1600" class="rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md relative cursor-pointer">
        <img src="https://placehold.co/400x280?text=Chicken+Vesuvio" alt="Traditional Italian Chicken Vesuvio dish with potatoes and herbs on ceramic plate" class="w-full h-48 object-cover" />
        <div class="p-4 bg-white">
          <h3 class="font-semibold text-lg mb-1">Chicken Vesuvio</h3>
          <p class="text-red-600 font-bold">Rs. 1600</p>
          <div class="flex items-center text-yellow-400">
            <span aria-label="4.9 stars rating">★ 4.9</span>
          </div>
        </div>
      </article>

      <article aria-label="Meal: Orange polenta cake, Rs. 320" class="rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md relative cursor-pointer">
        <img src="https://placehold.co/400x280?text=Orange+Polenta+Cake" alt="Italian orange polenta cake slice served on white dessert plate with fresh zest" class="w-full h-48 object-cover" />
        <div class="p-4 bg-white">
          <h3 class="font-semibold text-lg mb-1">Orange Polenta Cake</h3>
          <p class="text-red-600 font-bold">Rs. 320</p>
          <div class="flex items-center text-yellow-400">
            <span aria-label="4.5 stars rating">★ 4.5</span>
          </div>
        </div>
      </article>
    </div>
  </section>

  <!-- Indian Corner Section -->
  <section aria-labelledby="indian-corner-title" class="mb-24">
    <h2 id="indian-corner-title" class="font-bold text-2xl mb-4">Indian Corner</h2>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
      <article aria-label="Meal: Idlis, Rs. 175" class="rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md relative cursor-pointer">
        <img src="https://placehold.co/400x280?text=Idlis" alt="Steamed white idlis served traditionally on a banana leaf with chutney" class="w-full h-48 object-cover" />
        <div class="p-4 bg-white">
          <h3 class="font-semibold text-lg mb-1">Idlis</h3>
          <p class="text-red-600 font-bold">Rs. 175</p>
          <div class="flex items-center text-yellow-400">
            <span aria-label="4.5 stars rating">★ 4.5</span>
          </div>
        </div>
      </article>

      <article aria-label="Meal: Poori, Rs. 250" class="rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md relative cursor-pointer">
        <img src="https://placehold.co/400x280?text=Poori" alt="Golden Indian poori flatbreads with vegetable curry served on a steel plate" class="w-full h-48 object-cover" />
        <div class="p-4 bg-white">
          <h3 class="font-semibold text-lg mb-1">Poori</h3>
          <p class="text-red-600 font-bold">Rs. 250</p>
          <div class="flex items-center text-yellow-400">
            <span aria-label="4.7 stars rating">★ 4.7</span>
          </div>
        </div>
      </article>

      <article aria-label="Meal: Naan, Rs. 70" class="rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md relative cursor-pointer">
        <img src="https://placehold.co/400x280?text=Naan" alt="Soft Indian Naan bread freshly baked on Tandoor oven" class="w-full h-48 object-cover" />
        <div class="p-4 bg-white">
          <h3 class="font-semibold text-lg mb-1">Naan</h3>
          <p class="text-red-600 font-bold">Rs. 70</p>
          <div class="flex items-center text-yellow-400">
            <span aria-label="4.5 stars rating">★ 4.5</span>
          </div>
        </div>
      </article>

      <article aria-label="Meal: Butter chicken, Rs. 350" class="rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md relative cursor-pointer">
        <img src="https://placehold.co/400x280?text=Butter+Chicken" alt="Close-up of rich and creamy Indian Butter Chicken curry garnished with coriander" class="w-full h-48 object-cover" />
        <div class="p-4 bg-white">
          <h3 class="font-semibold text-lg mb-1">Butter chicken</h3>
          <p class="text-red-600 font-bold">Rs. 350</p>
          <div class="flex items-center text-yellow-400">
            <span aria-label="4.9 stars rating">★ 4.9</span>
          </div>
        </div>
      </article>
    </div>
  </section>
</main>

<footer class="bg-gray-100 py-8 text-gray-700 text-sm select-none">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
    <div>
      <h3 class="font-semibold mb-3">HomePlate</h3>
      <ul class="space-y-1">
        <li><a href="#" class="hover:underline focus:underline">Get Help</a></li>
        <li><a href="#" class="hover:underline focus:underline">Become a Cook</a></li>
        <li><a href="#" class="hover:underline focus:underline">Sign up to deliver</a></li>
      </ul>
    </div>
    <div>
      <h3 class="font-semibold mb-3">Community</h3>
      <ul class="space-y-1">
        <li><a href="#" class="hover:underline focus:underline">Cook near me</a></li>
        <li><a href="#" class="hover:underline focus:underline">Cities near me</a></li>
      </ul>
    </div>
    <div>
      <h3 class="font-semibold mb-3">About</h3>
      <ul class="space-y-1">
        <li><a href="#" class="hover:underline focus:underline">About HomePlate</a></li>
        <li><a href="#" class="hover:underline focus:underline">Pick up near me</a></li>
      </ul>
    </div>
    <div>
      <h3 class="font-semibold mb-3">Legal</h3>
      <ul class="space-y-1">
        <li><a href="#" class="hover:underline focus:underline">Privacy Policy</a></li>
        <li><a href="#" class="hover:underline focus:underline">Terms of Service</a></li>
      </ul>
    </div>
  </div>
  <div class="max-w-7xl mx-auto text-center text-gray-500 text-xs">
    © 2025 HomePlate, All rights reserved
  </div>
</footer>

</body>
</html>

