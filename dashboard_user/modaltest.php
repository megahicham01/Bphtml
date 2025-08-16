       <?php
                include '../config.php';

                $id_user = $_SESSION['id_user'];    
                // تعريف الاستعلام الأساسي لعرض جميع المنتجات
                $select_pr = "SELECT * FROM `produit`  WHERE `id_user` = '$id_user' ORDER BY id_produit DESC";
                $select_pr = "SELECT p.*, pi.image_destination, pi.ordre 
                FROM produit p
                LEFT JOIN produit_images pi ON p.id_produit = pi.id_produit
                WHERE p.id_user = '$id_user'
                ORDER BY p.id_produit DESC, pi.ordre ASC";
                    // تنفيذ الاستعلام
                $result = mysqli_query($connect, $select_pr);
                $products = [];  // مصفوفة لتخزين المنتجات
                while ($row = mysqli_fetch_assoc($result)) {
                    $id_prod = $row['id_produit'];

                    if (!isset($products[$id_prod])) {
                        // تعريف هيكل المنتج مع بياناته
                        $products[$id_prod] = [
                            'data' => $row,
                            'images' => [1 => 'default.jpg', 2 => 'default.jpg', 3 => 'default.jpg', 4 => 'default.jpg'],
                        ];
                    }
                    // إذا الصورة موجودة نعينها حسب الترتيب
                    if ($row['image_destination']) {
                        $products[$id_prod]['images'][$row['ordre']] = $row['image_destination'];
                    }}
                
                //2. عرض المودال لكل منتج باستخدام foreach -->
                
                foreach ($products as $id_prod => $prod) {
                ?>
                 <!-- Modal de modification de produit -->
            <div class="modal fade" id="editProduitModal_<?php echo $row['id_produit']; ?>" tabindex="-1" aria-labelledby="editProduitLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                    <div class="d-flex justify-content-end m-2">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                
                    <div class="modal-header ">
                       <h5 class="modal-title text-center mb-4 fw-bold text-warning" id="editProduitLabel">Modifier le produit</h5>
                    </div>

                    <div class="modal-body ps-4 ">   
                       
                        <!-- Formulaire de modification de produit -->
                    <form id="editProduitForm" action="includepreditpr.php" method="POST" enctype="multipart/form-data" >
                        <label class="form-label font-size-small fw-bold d-block">Modifiez les images</label>
                    <div class="row mb-3">
                        <div class="col-3">
                            
                                
                            <!-- اختيار صورة جديدة 1 -->
                             <?php foreach ($products as $id => $prod): ?>
                            <img src="<?php echo $prod['images'][1]; ?>" class="w-50" alt="<?php echo $row['titre']; ?>">
                            <input type="file" id="image_edit1" name="image_edit1" accept="image/*" hidden>
                            <label for="image_edit1" style="cursor: pointer;">
                                <i class="bi bi-plus-square-dotted" style="font-size: 2rem; color: #ff9900ff;"></i>
                            </label>
                        </div>
                        <div class="col-3">
                            <!-- اختيار صورة جديدة 2 -->
                            <img src="<?php echo $prod['images'][2]; ?>" class="w-50" alt="<?php echo $row['titre']; ?>">
                            <input type="file" id="image_edit2" name="image_edit2" accept="image/*" hidden>
                            <label for="image_edit2" style="cursor: pointer;">
                                <i class="bi bi-plus-square-dotted" style="font-size: 2rem; color: #ff9900ff;"></i>
                            </label>
                        </div>
                        <div class="col-3">
                            <!-- اختيار صورة جديدة 3 -->
                            <img src="<?php echo $products[$id_prod]['images'][$row['3']]; ?>" class="w-50" alt="<?php echo $row['titre']; ?>">
                            <input type="file" id="image_edit3" name="image_edit3" accept="image/*" hidden>
                            <label for="image_edit3" style="cursor: pointer;">
                                <i class="bi bi-plus-square-dotted" style="font-size: 2rem; color: #ff9900ff;"></i>
                            </label>
                        </div>
                        <div class="col-3">
                            <!-- اختيار صورة جديدة 4 -->
                            <img src="<?php echo $products[$id_prod]['images'][$row['4']]; ?>" class="w-50" alt="<?php echo $row['titre']; ?>">
                            <input type="file" id="image_edit4" name="image_edit4" accept="image/*" hidden>
                            <label for="image_edit4" style="cursor: pointer;">
                                <i class="bi bi-plus-square-dotted" style="font-size: 2rem; color: #ff9900ff;"></i>
                            </label>
                        </div>
                    </div>  
                    <?php endforeach; ?>                      
                        
                        <input type="hidden" id="modalIdProduit" name="id_produit" value="<?php echo $prod_id; ?>">

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label font-size-small fw-bold">Titre</label>
                                <input type="text" class="form-control font-size-small" id="modalTitre" name="edit_titre" value="<?php echo $row['titre'] ?>" required>
                            </div>

                            <div class="col-6 mb-3">
                                <label class="form-label font-size-small fw-bold">Description</label>
                                <textarea class="form-control font-size-small" id="modalDescription" name="edit_description" rows="3" required><?php echo $row['description'] ?></textarea>
                            </div>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Prix</label>
                                <input type="text" class="form-control font-size-small" id="modalPrix" name="edit_prix" value="<?php echo $row['prix'] ?>" required>
                            </div>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Quantité</label>
                                <input type="text" class="form-control font-size-small" id="modalQuantite" name="edit_quantite" value="<?php echo $row['quantite'] ?>" required>
                            </div>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Unité</label>
                                <select class="form-select font-size-small" id="modalUnite" name="edit_unite" required value="<?php echo $row['unite'] ?>" >
                                    <option selected disabled>Choisir</option>
                                    <option value="kg" <?php if($row['unite'] == 'kg') echo 'selected'; ?>>kg</option>
                                    <option value="piece" <?php if($row['unite'] == 'piece') echo 'selected'; ?>>pièce</option>
                                    <option value="lot" <?php if($row['unite'] == 'lot') echo 'selected'; ?>>lot</option>
                                    <option value="litre" <?php if($row['unite'] == 'litre') echo 'selected'; ?>>litre</option>
                                    <option value="metre" <?php if($row['unite'] == 'metre') echo 'selected'; ?>>mètre</option>
                                </select>
                            </div>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Poids / Volume</label>
                                <input type="text" class="form-control font-size-small" id="modalPoids" name="edit_poids" required value="<?php echo $row['poids'] ?>">
                            </div>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Unité de poids/volume</label>
                                <select class="form-select font-size-small" id="modalUnitePoids" name="edit_unite_poids" required value="<?php echo $row['unite_poids'] ?>">
                                    <option selected disabled>Choisir</option>
                                    <option value="gramme">gramme</option>
                                    <option value="kg">kg</option>
                                    <option value="litre">litre</option>
                                    <option value="ml">ml</option>
                                    <option value="m²">mètre carré</option>
                                </select>
                            </div>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Longueur</label>
                                <input type="text" class="form-control font-size-small" id="modalLongueur" name="edit_longueur" required value="<?php echo $row['longueur'] ?>">
                            </div>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Largeur</label>
                                <input type="text" class="form-control font-size-small" id="modalLargeur" name="edit_largeur" required value="<?php echo $row['largeur'] ?>">
                            </div>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Hauteur</label>
                                <input type="text" class="form-control font-size-small" id="modalHauteur" name="edit_hauteur" required value="<?php echo $row['hauteur'] ?>">
                            </div>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Unité dimension</label>
                                <select class="form-select font-size-small" id="modalUniteDimension" name="edit_unite_dimention" required value="<?php echo $row['unite_dimension'] ?>">
                                    <option selected disabled>Choisir</option>
                                    <option value="cm">cm</option>
                                    <option value="m">mètre</option>
                                </select>
                            </div>

                            <div class="col-6 mb-3">
                                <label class="form-label font-size-small fw-bold">Ville</label>
                                <select class="form-select font-size-small" id="modalVille" name="edit_ville" required value="<?php echo $row['ville'] ?>">
                                    <option selected disabled>Choisir</option>
                                    <?php include "../admin/products_globale/selectville.php"; ?>
                                    <!-- تُملأ المدن عبر PHP أو JavaScript -->
                                </select>
                            </div>
                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Temps de production</label>
                                <select class="form-select font-size-small" name="edit_temps_prod" required value="<?php echo $row['temps_prod'] ?>">
                                    <option selected disabled>Choisir durée</option>
                                    <option value="variable">variable</option>
                                    <option value="court" <?php if($row['temps_prod'] == 'court') echo 'selected'; ?>>court</option>
                                    <option value="moyen" <?php if($row['temps_prod'] == 'moyen') echo 'selected'; ?>>moyen</option>
                                    <option value="long" <?php if($row['temps_prod'] == 'long') echo 'selected'; ?>>long</option>
                                </select>
                            </div> 

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Niveau de technicité</label>
                                <select class="form-select font-size-small" name="edit_niveau_tech" required value="<?php echo $row['niveau_tech'] ?>">
                                    <option selected disabled>Choisir niveau</option>
                                    <option value="basique" <?php if($row['niveau_tech'] == 'basique') echo 'selected'; ?>>basique</option>
                                    <option value="intermediaire" <?php if($row['niveau_tech'] == 'intermediaire') echo 'selected'; ?>>intermédiaire</option>
                                    <option value="eleve" <?php if($row['niveau_tech'] == 'eleve') echo 'selected'; ?>>élevé</option>
                                </select>
                            </div>

                            <div class="col-4 mb-3"> 
                                <label class="form-label font-size-small fw-bold">Transmission du savoir-faire</label>
                                <select class="form-select font-size-small" name="input_savoir_faire" required value="<?php echo $row['savoir_faire'] ?>">
                                    <option selected disabled>Choisir mode</option>
                                    <option value="heritage_familial" <?php if($row['savoir_faire'] == 'heritage_familial') echo 'selected'; ?>>héritage familial</option>
                                    <option value="cooperatives_artisanales" <?php if($row['savoir_faire'] == 'cooperatives_artisanales') echo 'selected'; ?>>coopératives artisanales</option>
                                    <option value="apprentissage_formel" <?php if($row['savoir_faire'] == 'apprentissage_formel') echo 'selected'; ?>>apprentissage formel</option>
                                </select>
                            </div>
                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Type de production</label>
                                <select class="form-select font-size-small" name="edit_type_prod" required value="<?php echo $row['type_prod'] ?>">
                                    <option selected disabled>Choisir type</option>
                                    <option value="artisanale" <?php if($row['type_prod'] == 'artisanale') echo 'selected'; ?>>Artisanale</option>
                                    <option value="industrielle" <?php if($row['type_prod'] == 'industrielle') echo 'selected'; ?>>Industrielle</option>
                                    <option value="mixte" <?php if($row['type_prod'] == 'mixte') echo 'selected'; ?>>Mixte</option>
                                </select>
                            </div>
                                <label class="form-label font-size-small fw-bold">Origine des matériaux</label>
                                <select class="form-select font-size-small" name="edit_orgn_mater" required value="<?php echo $row['orgn_mater'] ?>">
                                    <option selected disabled>Choisir origine</option>
                                    <option value="naturelle" <?php if($row['orgn_mater'] == 'naturelle') echo 'selected'; ?>>naturelle</option>
                                    <option value="minerale" <?php if($row['orgn_mater'] == 'minerale') echo 'selected'; ?>>minérale</option>
                                    <option value="locale" <?php if($row['orgn_mater'] == 'locale') echo 'selected'; ?>>locale</option>
                                    <option value="recyclee" <?php if($row['orgn_mater'] == 'recyclee') echo 'selected'; ?>>recyclée</option>
                                    <option value="importe" <?php if($row['orgn_mater'] == 'importe') echo 'selected'; ?>>importé</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <h2 class="font-size-small fw-bold">Choisissez un groupe d’artisanat</h2>
                                <select id="groupeSelect2" name="edit_categorie" required  >
                                    <option value="" <?php if($row['categorie'] == '') echo 'selected'; ?>>-- Sélectionnez un catégorie --</option>
                                </select>
                                <div id="formContainer2" class="section"></div>
                            </div>

                            </div>

                            <script src="scriptselectprcopy.js"></script>
 
                        <div class="text-center mt-4">
                            <button type="submit" name="button_modifier_pr" class="btn btn-enregistrer fw-bold">Enregistrer les modifications</button>
                        </div>
                        
                        </form>
                        
                    </div>
                    </div>
                </div>
                </div>
                <?php
                        }
                    ?>

                    <script src="scriptmodalpr.js"></script>
                
