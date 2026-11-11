   <?php

$lang="EN";

$translations =[];

$fileTranslations = fopen("lang.csv","r");
while(!feof($fileTranslations))
    {
        $anotherLineOfText = fgets($fileTranslations);
        $oneLineArray = explode(";",$anotherLineOfText);
        if (count($oneLineArray)==3)
        {
            if ($lang=="EN")
            {
            $translations[$oneLineArray[0]] = $oneLineArray[1];
            }
            else{
                $translations[$oneLineArray[0]] = $oneLineArray[2];
            }
        }
    }

//var_dump($translations);


        function navigationBar($location)
        {
            ?>
    <nav>
        <ul id="main-menu">
            
        </ul>
        <ul id="language-menu">
            <li ><a onclick="$lang='EN'" onclick="<?php if($location=="Home"){print("index.php");} elseif($location=="Contact"){print("contact.php");}elseif($location=="About"){print("about.php");}else{print("products.php");}?>">English</a></li>
            <li ><a onclick="$lang='DE'" onclick="<?php if($location=="Home"){print("index.php");} elseif($location=="Contact"){print("contact.php");}elseif($location=="About"){print("about.php");}else{print("products.php");}?>">German</a></li>
        </ul>
    </nav>
            <?php
        }
   ?>