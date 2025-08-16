
                        <!-- Modal de modification de produit -->
                <div class="modal fade" id="modal_edit_imagepr" tabindex="-1" aria-labelledby="editProduitLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                    <div class="d-flex justify-content-end m-2">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-header">
                        <div class="text-center">
                            <img id="modalImage" src="" alt="Image du produit" style="width: 100px; height: 100px; object-fit: cover;" class="img-thumbnail mb-2">
                            <input type="file" class="form-control" name="image_edit" style="font-size: 0.65rem; padding: 2px; height: 30px;" >
                        </div>
                    </div>

                    <div class="modal-body">
                        <form id="editProduitForm" method="POST">
                            <input type="hidden" id="modalIdProduit" name="id_produit">

                            <div class="text-center mt-4">
                                <button type="submit" name="button_modifier" class="btn btn-primary">Enregistrer les modifications</button>
                            </div>
                        </form>
                    </div>
                    </div>
                </div>
                </div>


                


            <script src="scriptmodalpr.js"></script>


                
