<?php

?>
<div class="top-bar">
    <div class="title">
        
    </div>
    <div class="username">
        <?php
        if (isset($_SESSION['faculty_name'])) {
            echo "Welcome, " . htmlspecialchars($_SESSION['faculty_name']);
        }
        ?>
    </div>
</div>
