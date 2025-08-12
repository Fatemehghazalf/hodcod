<!doctype html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>تمرین تلوین مدرسه پارت</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;700&display=swap" rel="stylesheet">
 
  <style>
    body { font-family: 'Vazirmatn', sans-serif; }

    
    .card-bg { background-color: #ffffff; }
    .card { background-color: white; }
    .colored-shadow{
      box-shadow:0 4px 12px rgba(90, 74, 74, 0.329);
    }
    
  </style>
</head>
<body class="bg-gray-100 text-gray-800">

  <header class="max-w-7xl mx-auto px-4 py-4">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-6">
        <a href="#" class="flex items-center gap-2">
          <img src="<?php echo get_template_directory_uri(); ?>/img/HodeCode .png" alt=""  class="w-10 h-10 object-contain"/>
        </a>

        <nav class="hidden sm:flex items-center gap-6 text-gray-600">
          <a href="#" class="hover:text-gray-900">خانه</a>
          <a href="#" class="hover:text-gray-900">محصولات</a>
        </nav>
      </div>

      <div class="flex items-center gap-4">
        <a href="#" class="text-gray-600 hover:text-gray-900">ارتباط با ما</a>

        <a href="#" class="relative">
          <img src="<?php echo get_template_directory_uri(); ?>/img/shop.jpg" alt=""  class="w-7 h-7"/>
          <span class="absolute -top-2 -left-2 bg-red-500 text-white text-xs rounded-full px-1.5">1</span>
        </a>
      </div>
       <?php if (function_exists("the_custom_logo")){
                the_custom_logo();
            }?>
    </div>
  </header>