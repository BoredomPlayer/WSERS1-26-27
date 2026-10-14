   <?php
        function navigationBar($location,$language)
        {
            ?>
    <nav>
        <ul id="main-menu">
            <li><a <?php if($language=="EN"){ print ('href="index.php"');} else {print ('href="index-de.php"');}?><?php if ($location == "Home") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($language == "EN") {print "Home";} else {print "Home";}?></a></li>
            <li><a <?php if($language=="EN"){ print ('href="about.php"');} else {print ('href="about-de.php"');}?><?php if ($location == "About") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($language == "EN") {print "About";} else {print "Über Uns";}?></a></li>
            <li><a <?php if($language=="EN"){ print ('href="contact.php"');} else {print ('href="contact-de.php"');}?><?php if ($location == "Contact") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($language == "EN") {print "Contact Us";} else {print "Kontactiren Sie Uns";}?></a></li>
            <li><a <?php if($language=="EN"){ print ('href="products.php"');} else {print ('href="products-de.php"');}?><?php if ($location == "Products") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($language == "EN") {print "Products";} else {print "Produkte";}?></a></li>
        </ul>
        <ul id="language-menu">
            <li><a href="index.php"<?php if ($language == "EN") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($language == "EN") {print "English";} else {print "Englisch";}?></a></li>
            <li><a href="index-de.php"<?php if ($language == "DE") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($language == "EN") {print "German";} else {print "Deutsch";}?></a></li>
        </ul>
    </nav>
            <?php
        }
   ?>