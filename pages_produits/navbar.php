    <nav class="navbar p-3 row position-sticky top-0 start-0 w-100 mx-auto"  id="navbar">
        <div class="col-1" >
        <img src="../logo/SoukArtisan.png" style="height: 4rem;" >
        </div>

        <div class="col-11 navlist d-flex align-items-center justify-content-end">
            <ul class=" d-flex d-inline list-unstyled navlist d-flex align-items-center justify-content-end fw-bold">
                <li><a class="linav text-decoration-none " href="../index.php">Acceuil</a></li>
                <li class="px-4 text-white"><a class="linav text-decoration-none " href="../aboutus.php">Nous</a></li> 
                <form id="filter-form" action="" method="POST">
                    <li class="px-4 text-white row mx-auto">
                        <ul class="d-flex d-inline list-unstyled navlist d-flex align-items-center justify-content-end fw-bold">
                            <li>
                                <div id="trigger" class="input-group input-group-sm col-4 rounded-pill border border-success bg-white">
                                    <span class="input-group-text rounded-circle span_search text-white" id="inputGroup-sizing-sm">
                                        <button type="submit" name="search" class="btn btn-sm"><i class="bi bi-search"></i></button>
                                    </span>
                                    <input type="text" id="search" name="word" class="form-control bg-white rounded-pill border border-white" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" placeholder="Trouver un produit...">
                                    <select id="select_categorie" class="form-select col-3 rounded-pill bg-white border border-white" aria-label="choisir une ville" name="search_categorie">
                                        <option selected class="dual-lang" >catégorie الصنف</option>
                                        <?php
                                        include "../admin/products_globale/selectcategorie.php";
                                        ?>
                                    </select>
                                    <select id="select_ville" class="form-select col-3 rounded-pill bg-white border border-white" aria-label="choisir une ville" name="search_ville">
                                        <option selected  class="dual-lang" >ville المدينة</option>
                                        <?php
                                        include "../admin/products_globale/selectville.php";
                                        ?>
                                    </select>
                                </div>
                            </li>
                        </ul> <!-- عملية البحث-->          
                    </li>
                </form>          
                <li class="ps-5 ">
                    <a class="icon-link icon-link-hover text-decoration-none button_panier p-2 text-white bg-opacity-75 rounded" href="../register/login.php">
                        Connexion
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
                        </svg>
                    </a>
                </li>
            </ul>
        </div>
    </nav> 
