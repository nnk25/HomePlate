<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>HomePlate</title>
  <link rel="stylesheet" href="../assets/css/styles.css"/>
  <link href="https://unpkg.com/tailwindcss@1.9.6/dist/tailwind.min.css" rel="stylesheet">

</head>
<body>

 <?php
    include '../includes/components/navbar.php';
?>

        <div className="flex flex-col w-full m-0 p-0 gap-10">
            <div className="flex gap-4 justify-around bg-black text-white h-[115px] items-center m-0">
                <div className="flex"><a href="/"><img src="/logo.png" alt="" className='w-[213px] h-[85px]' /></a></div>
                <div className="flex gap-6">
                    <div className="grid grid-cols-2 w-[350px] h-[45px] bg-[#FFF8E5] rounded-4xl items-center px-1 justify-center">
                        <div className="w-[170px] h-[40px] bg-black rounded-4xl justify-center flex items-center">Delivery</div>
                        <div className="w-[170px] h-[40px] text-black rounded-4xl justify-center flex items-center">Pick up</div>
                    </div>
                    <input type="text" className='w-[453px] h-[45px] rounded-4xl bg-white outline-none text-black px-10' />
                </div>
                <div className="flex gap-4">
                    <a href="/login">
                        <button className='bg-transparent border-2 border-white rounded-4xl w-[133px] h-[45px]'>Login</button>
                    </a>
                    <a href="/register">
                        <button className='bg-white text-black border-2 border-white rounded-4xl w-[133px] h-[45px]'>Signup</button>
                    </a>
                </div>
            </div>

            <div className="flex gap-2 px-7 items-center">
                <div className=""><svg width="64" height="64" viewBox="0 0 24 24" fill="black" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15 18L7 12L15 6V18Z" />
                </svg>
                </div>

                <div className="flex gap-8 h-[100px] w-full my-8 mx-8">
                    
                    <div className="flex flex-col w-[60px] h-full gap-4">
                        <img src="/pizza.png" className='' alt="" />
                        <p>Lunch</p>
                    </div>

                </div>

                <div className="">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="black" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 6L17 12L9 18V6Z" />
                    </svg>
                </div>
            </div>


            <div className="grid grid-cols-2 gap-4 mx-[100px] my-[100px]">
                <div className="flex flex-col gap-4">
                    <div className="text-[40px] font-semibold">Taste Home <br />Today</div>
                    <div className="text-[24px] ">Bringing the flavors of your best  neighborhood’s <br />
                        best home cooks, fresh and full of love.</div>
                </div>
                <div className="flex gap-4 text-[24px]  ">
                    <div className="w-[300px] h-[230px] bg-[#FFB347] rounded-lg m-auto font-semibold place-content-center pl-[40px]">
                        <p>
                            Flat 20% <br />
                            off <br />
                            every <br />
                            Friday to Sunday <br />
                        </p>
                    </div>
                    <div className="w-[450px] h-[230px] bg-[#3BB44A] rounded-lg m-auto font-semibold place-content-center pl-[40px]">
                        <p>Get 40% offer  for your first 2  orders <br />
                            above Rs. 1000</p>
                        <button className='bg-white text-black border-2 border-white rounded-4xl w-[133px] h-[45px] text-[20px] mt-[15px]'>Use Code </button>
                    </div>
                </div>
            </div>

            <div className="flex flex-col gap-4 mx-10">
                <div className="text-[40px] font-semibold">Featured Meals Near Me</div>
                <div className="flex  gap-4 justify-center" >

                    
                    <div className="flex flex-col gap-4 w-[300px] h-[400px] bg-[#FFF8E5] rounded-lg ">
                        <img src="/rice.png" className='rounded-lg' alt="" />
                        <div className="flex flex-col p-5 gap-4">
                            <div className="flex justify-between items-center w-full">
                                <p className='text-[20px] font-semibold'>Rice & Curry</p>
                                <p className='text-[32px] font-semibold'>Rs. 300</p>
                            </div>
                            <div className="items-end flex gap-2">
                                <img src="/user.png" className='size-[50px] rounded-full object-cover' alt="" />
                                <div className="flex flex-col justify-around ">
                                    <p className='font-semibold'>John</p>
                                    <p>0.5km away</p>
                                </div>
                            </div>
                        </div>
                    </div>






                </div>




            </div>
            <div className="flex flex-col gap-4 mx-10 mt-[20px]">
                <div className="text-[40px] font-semibold">Featured Meals Near Me</div>
                <div className="flex overflow-x-auto gap-4 justify-center">

                  
                    <div className="flex flex-col gap-4 w-[300px] h-[400px] bg-[#FFF8E5] rounded-lg ">
                        <img src="/rice.png" className='rounded-lg' alt="" />
                        <div className="flex flex-col p-5 gap-4">
                            <div className="flex justify-between items-center w-full">
                                <p className='text-[20px] font-semibold'>Rice & Curry</p>
                                <p className='text-[32px] font-semibold'>Rs. 300</p>
                            </div>
                            <div className="items-end flex gap-2">
                                <img src="/user.png" className='size-[50px] rounded-full object-cover' alt="" />
                                <div className="flex flex-col justify-around ">
                                    <p className='font-semibold'>John</p>
                                    <p>0.5km away</p>
                                </div>
                            </div>
                        </div>
                    </div>






                </div>
            </div>

            <div className="flex flex-col gap-4 mx-10 mt-[20px]">
                <div className="text-[40px] font-semibold">Top Chefs Near Me</div>
                <div className="flex gap-2 px-7 items-center">
                    <div className=""><svg width="64" height="64" viewBox="0 0 24 24" fill="black" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 18L7 12L15 6V18Z" />
                    </svg>
                    </div>

                    <div className="flex gap-8 h-[100px] w-full my-8 mx-8">


                        <div className="w-[260px] h-[380px] rounded-lg flex flex-col items-center justify-around">
                            <img src="/user.png" className='size-[200px] rounded-full object-cover' alt="" />
                            <div className='text-[24px] font-semibold text-center'>Migara</div>
                            <div className='text-[20px] text-center'>4.7 (1000+)</div>
                            <button className='bg-black border-2 border-white rounded-4xl w-[180px] h-[45px]  text-white'>See Profile</button>
                        </div>
                        <div className="w-[260px] h-[380px] rounded-lg flex flex-col items-center justify-around">
                            <img src="/user.png" className='size-[200px] rounded-full object-cover' alt="" />
                            <div className='text-[24px] font-semibold text-center'>Migara</div>
                            <div className='text-[20px] text-center'>4.7 (1000+)</div>
                            <button className='bg-black border-2 border-white rounded-4xl w-[180px] h-[45px]  text-white'>See Profile</button>
                        </div>
                        <div className="w-[260px] h-[380px] rounded-lg flex flex-col items-center justify-around">
                            <img src="/user.png" className='size-[200px] rounded-full object-cover' alt="" />
                            <div className='text-[24px] font-semibold text-center'>Migara</div>
                            <div className='text-[20px] text-center'>4.7 (1000+)</div>
                            <button className='bg-black border-2 border-white rounded-4xl w-[180px] h-[45px]  text-white'>See Profile</button>
                        </div>
                        <div className="w-[260px] h-[380px] rounded-lg flex flex-col items-center justify-around">
                            <img src="/user.png" className='size-[200px] rounded-full object-cover' alt="" />
                            <div className='text-[24px] font-semibold text-center'>Migara</div>
                            <div className='text-[20px] text-center'>4.7 (1000+)</div>
                            <button className='bg-black border-2 border-white rounded-4xl w-[180px] h-[45px]  text-white'>See Profile</button>
                        </div>



                    </div>

                    <div className="">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="black" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9 6L17 12L9 18V6Z" />
                        </svg>
                    </div>
                </div>

            </div>



            <div className="flex flex-col gap-6 mx-10 mt-[300px]">
                <div className="text-[40px] font-semibold">Featured Meals Near Me</div>
                <div className="flex overflow-x-auto gap-4 justify-center" >

                   

                    <div className="flex flex-col gap-4 w-[300px] h-[400px] bg-[#FFF8E5] rounded-lg ">
                        <img src="/rice.png" className='rounded-lg' alt="" />
                        <div className="flex flex-col p-5 gap-4">
                            <div className="flex justify-between items-center w-full">
                                <p className='text-[20px] font-semibold'>Rice & Curry</p>
                                <p className='text-[32px] font-semibold'>Rs. 300</p>
                            </div>
                            <div className="items-end flex gap-2">
                                <img src="/user.png" className='size-[50px] rounded-full object-cover' alt="" />
                                <div className="flex flex-col justify-around ">
                                    <p className='font-semibold'>John</p>
                                    <p>0.5km away</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>


            <div className="grid grid-cols-3 gap-[20px] h-[400px] items-center px-[30px]">
                <div className=""><img src="/logo_black.png" className='w-[200px]' alt="" /></div>
                <div className=""><div className="flex flex-col">
                    <ul className='gap-[20px] flex flex-col'>
                        <li>Get help</li>
                        <li>Become a cook</li>
                        <li>Sign up to deliver</li>
                    </ul>
                </div></div>
                <div className=""><div className="flex flex-col">
                    <ul className='gap-[20px] flex flex-col'>
                        <li>Get help</li>
                        <li>Become a cook</li>
                        <li>Sign up to deliver</li>
                    </ul>
                </div></div>

            </div>
            <div className="text-center mb-[5px]">&copy; 2025 HomePlate, All rights reserved</div>
        </div>

    
