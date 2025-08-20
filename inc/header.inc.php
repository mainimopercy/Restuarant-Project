 <?php
    if (empty($headerImg)) {
        $headerImg = 'images/litoon-dev-JytWb3cFy40-unsplash.jpg';
    }
    ?>
 <!DOCTYPE html>
 <html lang="en">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <?php
        if (!empty($pageTitle)): ?>
         <title>Ambrosia Dining &bull; <?php echo $pageTitle; ?></title>
     <?php else: ?>
         <title>Ambrosia Dining</title>
     <?php endif; ?>

     <link rel="stylesheet" href="styles/General-CSS.css" />

     <style>
         .top {
             position: relative;
             height: 60vh;
             overflow: hidden;
             color: white;
             text-align: center;
             display: flex;
             align-items: center;
             justify-content: center;
         }

         .top::before {
             content: "";
             position: absolute;
             background-image: url('<?php echo $headerImg; ?>');
             inset: 0;
             filter: blur(6px) brightness(60%);
             transform: scale(1.05);
             z-index: 0;
             background-size: cover;
             background-position: center;
             background-repeat: no-repeat;
         }

         .top>* {
             position: relative;
             z-index: 1;
         }

         .active {
             background: rgb(0, 102, 255);
             color: whitesmoke;
         }
         .active:hover {
            background-color: black;
            color: white;
         }
     </style>

 </head>

 <body>

     <div class="top">
         <div class="top-bg">
             <div class="top-content">
                 <h1 id="first-heading">Ambrosia Dining</h1>
                 <p style="font-size: 2rem"><b>Where every bite feels divine</b></p>
                 <nav>
                    <?php if (!isset($pageKey)) $pageKey = '';?>
                    
                     <a href="our-mission.php"><button class="<?php if ($pageKey === 'our-mission') echo "active"; ?>" >Our-mission</button></a>
                     <a href="menu.php"><button class="<?php if ($pageKey === 'menu') echo "active"; ?>" >Menu</button></a>
                     <a href="ingredients.php"><button class="<?php if ($pageKey === 'ingredients') echo "active"; ?>">Ingredients</button></a>
                 </nav>
             </div>

         </div>

     </div>