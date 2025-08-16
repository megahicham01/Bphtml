<?php
include '../config.php';
$id_user = $_SESSION['id_user'];

// 1. جلب المنتجات
$select_pr = "SELECT * FROM produit WHERE id_user = '$id_user' ORDER BY id_produit DESC";
$result_pr = mysqli_query($connect, $select_pr);

$products = [];
while ($row_pr = mysqli_fetch_assoc($result_pr)) {
    $id_prod = $row_pr['id_produit'];
    $products[$id_prod] = [
        'data' => $row_pr,
        'images' => [
            1 => 'default.jpg',
            2 => 'default.jpg',
            3 => 'default.jpg',
            4 => 'default.jpg'
        ]
    ];
}

// 2. جلب الصور وربطها بالمنتجات
$select_images = "SELECT * FROM produit_images ORDER BY id_produit, ordre ASC";
$result_images = mysqli_query($connect, $select_images);

while ($row_img = mysqli_fetch_assoc($result_images)) {
    $id_prod = $row_img['id_produit'];
    $ordre = $row_img['ordre'];
    $image = $row_img['image_destination'];
    if (isset($products[$id_prod]) && !empty($image)) {
        $products[$id_prod]['images'][$ordre] = $image;
    }
}

// 3. عرض المنتجات والمودالات
foreach ($products as $id_prod => $prod): ?>
    <div class="modal fade" id="editProduitModal<?php echo $id_prod; ?>" tabindex="-1" aria-labelledby="editProduitLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="d-flex justify-content-end m-2">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-header">
                    <h5 class="modal-title text-center mb-4 fw-bold text-warning" id="editProduitLabel">Modifier le produit</h5>
                </div>

                <div class="modal-body ps-4">
                    <form id="editProduitForm<?php echo $id_prod; ?>" action="includepreditpr.php" method="POST" enctype="multipart/form-data">
                        <label class="form-label font-size-small fw-bold d-block">Modifiez les images</label>

                        <div class="row mb-3">
                            <?php for ($i = 1; $i <= 4; $i++): ?>
                                <div class="col-3">
                                    <img src="<?php echo $prod['images'][$i]; ?>" class="w-50 mb-2" alt="<?php echo $prod['data']['titre']; ?>">
                                    
                                    <input type="file" id="image_edit<?php echo $i; ?>_<?php echo $id_prod; ?>" name="image_edit<?php echo $i; ?>" accept="image/*" hidden>
                                    
                                    <label for="image_edit<?php echo $i; ?>_<?php echo $id_prod; ?>" style="cursor: pointer;">
                                        <i class="bi bi-plus-square-dotted" style="font-size: 2rem; color: #ff9900ff;"></i>
                                    </label>
                                    <!-- مكان عرض اسم الصورة -->
                                <span id="file_name_modal<?php echo $i; ?>" class="font-size-small"></span>
                                </div>
                            <?php endfor; ?>
                        </div>

                            <!-- معلومات المنتج -->
                        <input type="hidden" name="id_produit" value="<?php echo $id_prod; ?>">

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label font-size-small fw-bold">Titre</label>
                                <input type="text" class="form-control font-size-small" name="edit_titre" value="<?php echo $prod['data']['titre']; ?>" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label font-size-small fw-bold">Description</label>
                                <textarea class="form-control font-size-small" name="edit_description" rows="3" required><?php echo $prod['data']['description']; ?></textarea>
                            </div>
                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Prix</label>
                                <input type="text" class="form-control font-size-small" id="modalPrix" name="edit_prix" value="<?php echo $prod['data']['prix'] ?>" required>
                            </div>
                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Quantité</label>
                                <input type="text" class="form-control font-size-small" id="modalQuantite" name="edit_quantite" value="<?php echo $prod['data']['quantite'] ?>" required>
                            </div>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Unité</label>
                                <select class="form-select font-size-small" id="modalUnite" name="edit_unite" required value="<?php echo $prod['data']['unite'] ?>" >
                                    <option selected disabled>Choisir</option>
                                    <option value="kg" <?php if($prod['data']['unite'] == 'kg') echo 'selected'; ?>>kg</option>
                                    <option value="piece" <?php if($prod['data']['unite'] == 'piece') echo 'selected'; ?>>pièce</option>
                                    <option value="lot" <?php if($prod['data']['unite'] == 'lot') echo 'selected'; ?>>lot</option>
                                    <option value="litre" <?php if($prod['data']['unite'] == 'litre') echo 'selected'; ?>>litre</option>
                                    <option value="metre" <?php if($prod['data']['unite'] == 'metre') echo 'selected'; ?>>mètre</option>
                                </select>
                            </div>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Poids / Volume</label>
                                <input type="text" class="form-control font-size-small" id="modalPoids" name="edit_poids" required value="<?php echo $prod['data']['poids'] ?>">
                            </div>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Unité de poids/volume</label>
                                <select class="form-select font-size-small" id="modalUnitePoids" name="edit_unite_poids" required value="<?php echo $prod['data']['unite_poids'] ?>">
                                    <option selected disabled>Choisir</option>
                                    <option value="gramme" <?php if($prod['data']['unite_poids'] == 'gramme') echo 'selected'; ?>>gramme</option>
                                    <option value="kg" <?php if($prod['data']['unite_poids'] == 'kg') echo 'selected'; ?>>kg</option>
                                    <option value="litre" <?php if($prod['data']['unite_poids'] == 'litre') echo 'selected'; ?>>litre</option>
                                    <option value="ml" <?php if($prod['data']['unite_poids'] == 'ml') echo 'selected'; ?>>ml</option>
                                    <option value="m²" <?php if($prod['data']['unite_poids'] == 'm²') echo 'selected'; ?>>mètre carré</option>
                                </select>
                            </div>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Ville</label>
                                <select class="form-select font-size-small" id="modalVille" name="edit_ville" required value="<?php echo $prod['data']['ville'] ?>">
                                    <option selected disabled><?php echo $prod['data']['ville'] ?></option>
                                    <?php include "../admin/products_globale/selectville.php"; ?>
                                    <!-- تُملأ المدن عبر PHP أو JavaScript -->
                                </select>
                            </div>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Temps de production</label>
                                <select class="form-select font-size-small" name="edit_temps_prod" required value="<?php echo $prod['data']['temps_prod'] ?>">
                                    <option selected disabled>Choisir durée</option>
                                    <option value="variable" <?php if($prod['data']['temps_prod'] == 'variable') echo 'selected'; ?>>variable</option>
                                    <option value="court" <?php if($prod['data']['temps_prod'] == 'court') echo 'selected'; ?>>court</option>
                                    <option value="moyen" <?php if($prod['data']['temps_prod'] == 'moyen') echo 'selected'; ?>>moyen</option>
                                    <option value="long" <?php if($prod['data']['temps_prod'] == 'long') echo 'selected'; ?>>long</option>
                                </select>
                            </div> 

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Niveau de technicité</label>
                                <select class="form-select font-size-small" name="edit_niveau_tech" required value="<?php echo $prod['data']['niveau_tech'] ?>">
                                    <option selected disabled>Choisir niveau</option>
                                    <option value="basique" <?php if($prod['data']['niveau_tech'] == 'basique') echo 'selected'; ?>>basique</option>
                                    <option value="intermediaire" <?php if($prod['data']['niveau_tech'] == 'intermediaire') echo 'selected'; ?>>intermédiaire</option>
                                    <option value="eleve" <?php if($prod['data']['niveau_tech'] == 'eleve') echo 'selected'; ?>>élevé</option>
                                </select>
                            </div>

                            <div class="col-4 mb-3"> 
                                <label class="form-label font-size-small fw-bold">Transmission du savoir-faire</label>
                                <select class="form-select font-size-small" name="input_savoir_faire" required value="<?php echo $prod['data']['savoir_faire'] ?>">
                                    <option selected disabled>Choisir mode</option>
                                    <option value="heritage_familial" <?php if($prod['data']['savoir_faire'] == 'heritage_familial') echo 'selected'; ?>>héritage familial</option>
                                    <option value="cooperatives_artisanales" <?php if($prod['data']['savoir_faire'] == 'cooperatives_artisanales') echo 'selected'; ?>>coopératives artisanales</option>
                                    <option value="apprentissage_formel" <?php if($prod['data']['savoir_faire'] == 'apprentissage_formel') echo 'selected'; ?>>apprentissage formel</option>
                                </select>
                            </div>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Origine des matériaux</label>
                                <select class="form-select font-size-small" name="edit_orgn_mater" required value="<?php echo $prod['data']['orgn_mater'] ?>">
                                    <option selected disabled>Choisir origine</option>
                                    <option value="naturelle" <?php if($prod['data']['orgn_mater'] == 'naturelle') echo 'selected'; ?>>naturelle</option>
                                    <option value="minerale" <?php if($prod['data']['orgn_mater'] == 'minerale') echo 'selected'; ?>>minérale</option>
                                    <option value="locale" <?php if($prod['data']['orgn_mater'] == 'locale') echo 'selected'; ?>>locale</option>
                                    <option value="recyclee" <?php if($prod['data']['orgn_mater'] == 'recyclee') echo 'selected'; ?>>recyclée</option>
                                    <option value="importe" <?php if($prod['data']['orgn_mater'] == 'importe') echo 'selected'; ?>>importé</option>
                                </select>
                            </div>
                            
                            <p class="fw-bold font-size-medium">Dimensions:</p>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Longueur</label>
                                <input type="text" class="form-control font-size-small" id="modalLongueur" name="edit_longueur" required value="<?php echo $prod['data']['longueur'] ?>">
                            </div>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Largeur</label>
                                <input type="text" class="form-control font-size-small" id="modalLargeur" name="edit_largeur" required value="<?php echo $prod['data']['largeur'] ?>">
                            </div>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Hauteur</label>
                                <input type="text" class="form-control font-size-small" id="modalHauteur" name="edit_hauteur" required value="<?php echo $prod['data']['hauteur'] ?>">
                            </div>

                            <div class="col-4 mb-3">
                                <label class="form-label font-size-small fw-bold">Unité de dimension</label>
                                <select class="form-select font-size-small" id="modalUniteDimension" name="edit_unite_dimention" required value="<?php echo $prod['data']['unite_dimension'] ?>">
                                    <option selected disabled>Choisir</option>
                                    <option value="cm" <?php if($prod['data']['unite_dimension'] == 'cm') echo 'selected'; ?>>cm</option>
                                    <option value="m" <?php if($prod['data']['unite_dimension'] == 'm') echo 'selected'; ?>>mètre</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <h2 class="font-size-small fw-bold">Choisissez un groupe d’artisanat</h2>
                                <select id="groupeSelect2" name="edit_categorie" >
                                    <option value="" <?php if($prod['data']['categorie'] == '') echo 'selected'; ?>><?php echo $prod['data']['categorie']; ?></option>
                                </select>
                                <div id="formContainer2" class="section"></div>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" name="button_modifier_pr" class="btn btn-enregistrer fw-bold">Enregistrer les modifications</button>
                            </div>
                        </div> <!-- row -->
                    </form>
                </div> <!-- modal-body -->
            </div> <!-- modal-content -->
        </div> <!-- modal-dialog -->
    </div> <!-- modal -->
<?php endforeach; ?>

<script src="scriptmodalpr.js"></script>
<script src="scriptaffichtitreimagemodal.js"></script>

<script src="scriptselectprformodal.js"></script>

