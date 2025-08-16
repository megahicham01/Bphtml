        <div class="col-2">
            <div class="sidebar d-flex flex-column ">
                <h4 class="text-center">Parametres</h4>
                <ul class="main_menu_list unordered_list navbar-nav">
                    <li class="anav nav-item fw-bold my-3 ">
                      <a class="font-size-small nav-link navbar-text" aria-current="page" href="../../index.php">page index</a>
                    </li>
                    <?php
                      include ('../../config.php');
                      $jibdata = "SELECT * FROM `admin_tables`  ";
                      $dirlordre = mysqli_query($connect,$jibdata); 
                      while($starjdid = mysqli_fetch_array($dirlordre)){
                    ?>
                    <li class="anav nav-item fw-bold">
                      <a class="font-size-small nav-link navbar-text" aria-current="page" href="../<?php echo $starjdid['refer']?>#<?php echo $starjdid['id_div']?>" ><?php echo $starjdid['nav']?></a>
                    <?php
                    }
                    ?>
                  </ul>
                <!-- زر السهم -->
                <button class="toggle-btn" id="toggleSidebar">←</button>
            </div>
        </div>