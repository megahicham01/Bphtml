<?php
session_start();
if(!isset($_SESSION['email'])){
  header("location:../register/login.php");
}else{
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products JIHAD</title>

    <link rel="stylesheet" href="../style.css?v=<?php echo time(); ?>">
    <link rel="icon" href="../logo/SoukArtisan.png" type="image/x-jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
</head>
<body class="bg-light bg-opacity-20">

<!-- الشريط الجانبي -->
<?php include('sidebar.php'); ?>

<section class="border rounded mb-3 mx-auto bg-light bg-opacity-75">
        <div class="d-flex justify-content-center">
            <h3 class="text-decoration-underline mb-2 ">Ajout Produits</h3>
        </div>
      <div class="d-flex justify-content-center mt-3 ms-5">   
        <div class="w-75 col-10">  
            <form id="productForm" action="includepr.php" method="POST" enctype="multipart/form-data" class="border p-4 rounded">

                <!-- Hidden user ID -->
                <input type="hidden" name="id_user" value="<?php echo $_SESSION['id_user']; ?>">

                <!-- Fields générale -->
                <div class="row">
                    <div class="col-6 mb-3">
                    <label class="form-label">Titre</label>
                    <textarea class="form-control" name="input_titre" required></textarea>
                    </div>
                    <div class="col-6 mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="input_description" rows="3" required></textarea>
                    </div>
                    <div class="col-4 mb-3">
                    <label class="form-label">Prix</label>
                    <input type="text" class="form-control" name="input_prix" required>
                    </div>
                    <div class="col-4 mb-3">
                    <label class="form-label">Quantité</label>
                    <input type="text" class="form-control" name="input_quantite" required>
                    </div>
                    <div class="col-4 mb-3">
                    <label class="form-label">Unité</label>
                    <select class="form-select" name="input_unite" required>
                        <option selected disabled>Choisir unité</option>
                        <option value="unite">unité</option>
                        <option value="piece">pièce</option>
                        <option value="lot">lot</option>
                        <option value="litre">litre</option>
                        <option value="metre">mètre</option>
                    </select>
                    </div>
                    <div class="col-6 mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" class="form-control" name="input_image" required>
                    </div>
                    <div class="col-6 mb-3">
                    <label class="form-label">Ville</label>
                    <select class="form-select" name="ville" required>
                        <option selected disabled>Choisir ville</option>
                        <?php include "../products_globale/selectville.php"; ?>
                    </select>
                    </div>
                     <h2>Choisissez un groupe d’artisanat</h2>
  <select id="groupeSelect">
    <option value="">-- Sélectionnez un groupe --</option>
  </select>

  <div id="formContainer" class="section"></div>

    <script>
                        const data = {
                            "Textile & Tissage": {
                                "les types d'arisanat dans le groupe": ["Tissage de laine",
                                "Tissage de soie Sabra",
                                "Tissage de soie de ver à soie",
                                "Tissage Boucherouite",
                                "Tissage de cheveux",
                                "Broderie",
                                "Tapisserie"
                                ],
                                "Caractères": {
                                "Matière première": [
                                    "laine",
                                    "soie Sabra",
                                    "soie de ver à soie",
                                    "textiles recyclés",
                                    "cheveux naturels",
                                    "coton",
                                    "fils synthétiques",
                                    "lin",
                                    "chanvre",
                                    "jute",
                                    "alpaga",
                                    "cachemire",
                                    "angora",
                                    "mohair",
                                    "coton bio",
                                    "fibres de palmier",
                                    "fibres de roseau",
                                    "fibres de paille",
                                    "fibres de palmier dattier",
                                    "fibre de cactus"
                                ],
                                "Techniques de fabrication": [
                                    "tissage manuel",
                                    "métier à tisser traditionnel",
                                    "broderie à la main",
                                    "tapisserie murale"
                                ],
                                "Utilisation finale": [
                                    "vêtements",
                                    "décoration intérieure",
                                    "accessoires",
                                    "objets rituels"
                                ],
                                "Fonction, Motifs et styles": [
                                    "géométriques",
                                    "floraux",
                                    "traditionnels berbères",
                                    "abstraits"
                                ],
                                "Finitions, Fonction décorative ou pratique": [
                                    "décorative",
                                    "pratique",
                                    "rituelle"
                                ]
                                }
                            },
                            "Matières animales et ornement": {
                                "les types d'arisanat dans le groupe": [
                                "Artisanat de plumes",
                                "Travail de la fourrure",
                                "Tannerie brute",
                                "Tannerie préparée",
                                "Décoration sur cuir  (matières animales et ornement)"
                                ],
                                "Caractères": {
                                "Matière première": [
                                    "plumes",
                                    "fourrure",
                                    "peaux brutes",
                                    "peaux tannées",
                                    "cuir décoré",
                                    "laine",
                                    "poils de chèvre",
                                    "soie d’araignée (rare)",
                                    "cornes",
                                    "os",
                                    "ivoire (anciennement)",
                                    "plumes d’oiseaux migrateurs",
                                    "plumes d’autruche",
                                    "peaux de serpent",
                                    "cuir de dromadaire",
                                    "peaux de mouton",
                                    "crins de cheval",
                                    "tendons",
                                    "coquilles d’escargot (ornement)"
                                ],
                                "Techniques de fabrication": [
                                    "tannage traditionnel",
                                    "nettoyage",
                                    "teinture",
                                    "découpe",
                                    "gravure sur cuir",
                                    "assemblage"
                                ],
                                "Utilisation finale": [
                                    "vêtements",
                                    "accessoires",
                                    "objets décoratifs",
                                    "éléments rituels"
                                ],
                                "Fonction, Motifs et styles": [
                                    "esthétique",
                                    "isolante",
                                    "symbolique"
                                ],
                                "Finitions, Fonction décorative ou pratique": [
                                    "gravures",
                                    "motifs géométriques",
                                    "motifs floraux",
                                    "ornements traditionnels"
                                ]
                                }
                            },
                            "Bois et Sculpture": {
                                "les types d'arisanat dans le groupe": [
                                "Menuiserie traditionnelle",
                                "Sculpture sur bois",
                                "Marqueterie",
                                "Ébénisterie"
                                ],
                                "Caractères": {
                                "Matière première": [
                                    "Cèdre",
                                    "Chêne",
                                    "Pin",
                                    "Olivier",
                                    "Eucalyptus",
                                    "Érable",
                                    "Acajou",
                                    "Thuya",
                                    "Saule",
                                    "Hêtre",
                                    "Sciure de bois",
                                    "bois noble",
                                    "bois local",
                                    "MDF",
                                    "Noyer",
                                    "Platane",
                                    "Ébène",
                                    "Frêne",
                                    "Bouleau",
                                    "Peuplier",
                                    "Tilleul",
                                    "If",
                                    "Robinier",
                                    "Bois de palmier"
                                ],
                                "Techniques de fabrication": [
                                    "menuiserie manuelle",
                                    "sculpture en relief",
                                    "marqueterie",
                                    "assemblage",
                                    "tournage",
                                    "polissage"
                                ],
                                "Utilisation finale": [
                                    "mobilier",
                                    "décoration",
                                    "boiseries intérieures",
                                    "objets d’art"
                                ],
                                "Fonction, Motifs et styles": [
                                    "motifs géométriques",
                                    "floraux",
                                    "arabesques",
                                    "calligraphie"
                                ],
                                "Finitions, Fonction décorative ou pratique": [
                                    "cirée",
                                    "vernissée",
                                    "peinte",
                                    "gravée"
                                ]
                                }
                            },
                            "Terre, Céramique & Verre": {
                                "les types d'arisanat dans le groupe": [
                                "Mosaïque et Zellige",
                                "Poterie et céramique",
                                "Peinture et gravure sur céramique",
                                "Vitrail",
                                "Soufflage du verre"
                                ],
                                "Caractères": {
                                "Matière première": [
                                    "mosaïque",
                                    "zellige",
                                    "argile",
                                    "faïence",
                                    "céramique",
                                    "verre soufflé",
                                    "verre coloré",
                                    "émail",
                                    "terre cuite",
                                    "grès",
                                    "porcelaine",
                                    "sable siliceux",
                                    "kaolin",
                                    "pâte de verre",
                                    "vitrail",
                                    "pâte de quartz",
                                    "cristal",
                                    "engobe",
                                    "glaçure"
                                ],
                                "Techniques de fabrication": [
                                    "tournage",
                                    "modelage",
                                    "moulage",
                                    "cuisson",
                                    "émaillage",
                                    "peinture",
                                    "gravure",
                                    "assemblage de tesselles"
                                ],
                                "Utilisation finale": [
                                    "peinture à la main",
                                    "gravure",
                                    "vernissage",
                                    "incrustation",
                                    "coloration au feu"
                                ],
                                "Fonction, Motifs et styles": [
                                    "zellige",
                                    "vaisselle",
                                    "objets décoratifs",
                                    "vitraux",
                                    "carreaux muraux"
                                ],
                                "Finitions, Fonction décorative ou pratique": [
                                    "motifs géométriques",
                                    "floraux",
                                    "calligraphie",
                                    "motifs andalous-marocains"
                                ]
                                }
                            },"Métal & Forgerie": {
                                "les types d'arisanat dans le groupe": [
                                "Forge traditionnelle",
                                "Gravure sur métal",
                                "Bijouterie",
                                "Fabrication d’ustensiles en cuivre",
                                "Fabrication d’ustensiles en argent",
                                "Sculpture métallique",
                                "Fabrication d’armes décoratives"
                                ],
                                "Caractères": {
                                "Matière première": [
                                    "fer",
                                    "cuivre",
                                    "argent",
                                    "laiton",
                                    "bronze",
                                    "acier",
                                    "or (bijouterie)",
                                    "étain",
                                    "plomb",
                                    "aluminium",
                                    "zinc",
                                    "cobalt",
                                    "nickel",
                                    "titane",
                                    "platine",
                                    "palladium"
                                ],
                                "Techniques de fabrication": [
                                    "forge à chaud",
                                    "martelage",
                                    "soudure",
                                    "moulage",
                                    "gravure",
                                    "ciselure",
                                    "fonte",
                                    "filigrane"
                                ],
                                "Utilisation finale": [
                                    "bijoux",
                                    "ustensiles",
                                    "armes décoratives",
                                    "sculptures",
                                    "objets utilitaires et décoratifs"
                                ],
                                "Fonction, Motifs et styles": [
                                    "motifs géométriques",
                                    "floraux",
                                    "calligraphie",
                                    "motifs berbères et andalous"
                                ],
                                "Finitions, Fonction décorative ou pratique": [
                                    "gravure à la main",
                                    "incrustation",
                                    "polissage",
                                    "dorure",
                                    "niellage"
                                ]
                                }
                            },
                            "artisanat du cuir": {
                                "les types d'arisanat dans le groupe": [
                                "Confection de vêtements en cuir",
                                "Fabrication de chaussures en cuir",
                                "Fabrication de sacs en cuir",
                                "Fabrication de ceintures en cuir"
                                ],
                                "Caractères": {
                                "Matière première": [
                                    "cuir naturel",
                                    "cuir tanné végétal",
                                    "cuir teint",
                                    "cuir recyclé",
                                    "cuir de chèvre",
                                    "cuir de mouton",
                                    "cuir de dromadaire",
                                    "cuir de vache",
                                    "cuir verni",
                                    "cuir suédé",
                                    "cuir gras",
                                    "cuir bouilli",
                                    "cuir cordovan",
                                    "cuir d’autruche",
                                    "cuir exotique (serpent)",
                                    "cuir exotique (crocodile)"
                                ],
                                "Techniques de fabrication": [
                                    "coupe",
                                    "couture manuelle",
                                    "couture machine",
                                    "collage",
                                    "moulage"
                                ],
                                "Utilisation finale": [
                                    "vêtements",
                                    "accessoires",
                                    "objets décoratifs",
                                    "éléments rituels"
                                ],
                                "Fonction, Motifs et styles": [
                                    "gravure",
                                    "embossage",
                                    "peinture sur cuir",
                                    "incrustation",
                                    "perforation"
                                ],
                                "Finitions, Fonction décorative ou pratique": [
                                    "vêtements en cuir",
                                    "chaussures en cuir",
                                    "sacs en cuir",
                                    "ceintures en cuir"
                                ]
                                }
                            }, "matières naturelles & recyclage": {
                                "les types d'arisanat dans le groupe": [
                                "Art du recyclage",
                                "Artisanat de paille, palmier et roseau",
                                "Fabrication de paniers",
                                "Fabrication de nattes",
                                "Fabrication de cordes artisanales"
                                ],
                                "Caractères": {
                                "Matière première": [
                                    "paille",
                                    "palmier",
                                    "roseau",
                                    "fibres végétales",
                                    "matériaux recyclés (papier, tissu, plastique)",
                                    "osier",
                                    "jonc",
                                    "raphia",
                                    "jute",
                                    "chanvre",
                                    "coton recyclé",
                                    "laine recyclée",
                                    "cuir recyclé",
                                    "bois recyclé",
                                    "coquillages",
                                    "feuilles séchées",
                                    "fibres de palmier dattier"
                                ],
                                "Techniques de fabrication": [
                                    "tressage",
                                    "vannerie",
                                    "tissage",
                                    "nouage",
                                    "tricotage"
                                ],
                                "Utilisation finale": [
                                    "vêtements",
                                    "décoration intérieure",
                                    "accessoires",
                                    "objets rituels",
                                    "paniers",
                                    "nattes",
                                    "cordes",
                                    "objets décoratifs"
                                ],
                                "Fonction, Motifs et styles": [
                                    "motifs géométriques",
                                    "naturels",
                                    "simples"
                                ],
                                "Finitions, Fonction décorative ou pratique": [
                                    "utilitaire (rangement, transport)",
                                    "décoratif",
                                    "écologique"
                                ]
                                }
                            },"décoration & art visuel": {
                                "les types d'arisanat dans le groupe": [
                                "Peinture et décoration",
                                "Sculpture sur pierre et plâtre",
                                "Décoration de bougies"
                                ],
                                "Caractères": {
                                "Matière première": [
                                    "pierre",
                                    "plâtre",
                                    "cire",
                                    "bois",
                                    "peinture",
                                    "cire de bougie",
                                    "toile",
                                    "pigments naturels",
                                    "argile",
                                    "verre",
                                    "métal",
                                    "textile",
                                    "résine",
                                    "encre",
                                    "dorure",
                                    "mosaïque",
                                    "zellige",
                                    "terre cuite",
                                    "verre coloré",
                                    "papier mâché",
                                    "tissus décoratifs"
                                ],
                                "Techniques de fabrication": [
                                    "peinture",
                                    "sculpture",
                                    "gravure",
                                    "modelage",
                                    "décoration manuelle"
                                ],
                                "Utilisation finale": [
                                    "décoration intérieure",
                                    "accessoires",
                                    "objets rituels",
                                    "paniers",
                                    "nattes",
                                    "cordes",
                                    "objets décoratifs"
                                ],
                                "Fonction, Motifs et styles": [
                                    "décoratif",
                                    "rituel",
                                    "artistique"
                                ],
                                "Finitions, Fonction décorative ou pratique": [
                                    "motifs floraux",
                                    "géométriques",
                                    "abstraits",
                                    "traditionnels"
                                ]
                                }
                            },"cosmétiques & parfumerie": {
                                "les types d'arisanat dans le groupe": [
                                "Fabrication d'Aker Fassi",
                                "Fabrication de Siwak",
                                "Fabrication du Kohl",
                                "Fabrication de parfums",
                                "Fabrication d'encens",
                                "Fabrication d'eau de rose",
                                "Fabrication d'eau de fleur d'oranger",
                                "FabricationEncens de harmel",
                                "FabricationEncens Jawi"
                                ],
                                "Caractères": {
                                "Matière première": [
                                    "Aker Fassi",
                                    "Siwak",
                                    "Kohl",
                                    "parfums",
                                    "encens",
                                    "eau de rose",
                                    "eau de fleur d’oranger",
                                    "encens harmel",
                                    "encens Jawi",
                                    "huile d’argan",
                                    "huile de figue de barbarie",
                                    "savon noir",
                                    "ghassoul",
                                    "henné",
                                    "eau de mélisse",
                                    "huile essentielle de menthe",
                                    "huile essentielle d’eucalyptus",
                                    "beurre de karité",
                                    "cires naturelles",
                                    "poudres végétales",
                                    "eaux florales",
                                    "lotions tonifiantes",
                                    "parfum solide"
                                ],
                                "Techniques de fabrication": [
                                    "macération",
                                    "distillation",
                                    "broyage",
                                    "mélange",
                                    "séchage",
                                    "infusion"
                                ],
                                "Utilisation finale": [
                                    "cosmétiques",
                                    "soins personnels",
                                    "parfumerie",
                                    "rituels",
                                    "purification"
                                ],
                                "Fonction, Motifs et styles": [
                                    "cosmétiques",
                                    "soins personnels",
                                    "parfumerie",
                                    "rituels",
                                    "purification"
                                ],
                                "Finitions, Fonction décorative ou pratique": [
                                    "poudres",
                                    "liquides",
                                    "pastilles",
                                    "bâtons",
                                    "huiles"
                                ]
                                }
                            },"produits alimentaires traditionnels": {
                                "les types d'arisanat dans le groupe": [
                                "Pâtisserie traditionnelle",
                                "Production de miel et huiles naturelles",
                                "Fabrication de conserves traditionnelles",
                                "Fabrication de viande séchée"
                                ],
                                "Caractères": {
                                "Matière première": [
                                    "pâtisserie traditionnelle",
                                    "miel",
                                    "huiles naturelles",
                                    "conserves",
                                    "viande séchée",
                                    "olives",
                                    "argan",
                                    "dattes",
                                    "couscous",
                                    "tajine",
                                    "harira",
                                    "figues sèches",
                                    "amandes",
                                    "olives marinées",
                                    "pastilla",
                                    "thé à la menthe",
                                    "msemen",
                                    "baghrir",
                                    "zaalouk",
                                    "rghaif",
                                    "sellou",
                                    "beurre clarifié (smen)",
                                    "loukoum",
                                    "halwa",
                                    "chebakia",
                                    "bocaux de légumes fermentés",
                                    "jus naturels",
                                    "confitures artisanales",
                                    "épices traditionnelles"
                                ],
                                "Techniques de fabrication": [
                                    "cuisson",
                                    "séchage",
                                    "conservation",
                                    "fermentation",
                                    "pressage"
                                ],
                                "Utilisation finale": [
                                    "gâteaux",
                                    "confitures",
                                    "sirops",
                                    "viandes séchées",
                                    "huiles",
                                    "conserves en bocaux"
                                ],
                                "Fonction, Motifs et styles": [
                                    "alimentation",
                                    "alimentation festive",
                                    "nutrition",
                                    "médecine traditionnelle"
                                ],
                                "Finitions, Fonction décorative ou pratique": [
                                    "gâteaux",
                                    "confitures",
                                    "sirops",
                                    "viandes séchées",
                                    "huiles",
                                    "conserves en bocaux"
                                ]
                                }
                            }
                        }
                        const select = document.getElementById('groupeSelect');
                        const container = document.getElementById('formContainer');

                        // Remplir la liste des groupes
                        for (const groupe in data) {
                        const option = document.createElement('option');
                        option.value = groupe;
                        option.textContent = groupe;
                        select.appendChild(option);
                        }

                        select.addEventListener('change', () => {
                        container.innerHTML = '';
                        const selectedGroup = select.value;
                        if (!selectedGroup) return;

                        const groupData = data[selectedGroup];
                        
                        // Afficher les types d’artisanat
                        const typesSection = document.createElement('div');
                        typesSection.classList.add('section');
                        typesSection.innerHTML = `<h3>Types d’artisanat dans ce groupe</h3>`;
                        groupData["les types d'arisanat dans le groupe"].forEach(type => {
                            const checkbox = document.createElement('div');
                            checkbox.innerHTML = `<label><input type="checkbox" name="typeArtisanat" value="${type}"> ${type}</label>`;
                            typesSection.appendChild(checkbox);
                        });
                        container.appendChild(typesSection);

                        // Afficher les caractères
                        const caracteres = groupData["Caractères"];
                        for (const caractere in caracteres) {
                            const section = document.createElement('div');
                            section.classList.add('caractere');
                            const label = document.createElement('label');
                            label.textContent = caractere;
                            section.appendChild(label);

                            const boxContainer = document.createElement('div');
                            boxContainer.classList.add('checkboxes');

                            caracteres[caractere].forEach(valeur => {
                            const checkbox = document.createElement('div');
                            checkbox.innerHTML = `<label><input type="checkbox" name="${caractere}" value="${valeur}"> ${valeur}</label>`;
                            boxContainer.appendChild(checkbox);
                            });

                            section.appendChild(boxContainer);
                            container.appendChild(section);
                        }
                        });
                    </script>

                <!-- زر الإرسال -->
                <div class="text-center mt-4">
                    <button type="submit" name="button_ajouter" class="btn btn-success">Ajouter</button>
                </div>

            </form>


          

        </div>
        </div>
    </div>
    <div class=" d-flex justify-content-end ">
        <table class="table-products table table-bordered border-dark mt-5 position-relative">
            <thead class="position-sticky top-0">
                <tr class="row">
                    <td class="col-1" hidden>id_user</td>
                    <th class="col-2">Titre</th>
                    <th class="col-2">Description</th>
                    <th class="col-2">
                        <form id="filter-form" action="" method="POST">
                            <div class="input-group mb-3 font-size-small ">
                                <button class="btn btn-outline-secondary font-size-small " type="submit" name="search">
                                    <i class="bi bi-search font-size-small"></i>
                                </button>
                                <select class="form-select font-size-small" id="inputGroupSelect01" name="search_categorie">
                                    <option selected>categorie</option>
                                    <?php
                                        include "../products_globale/selectcategorie.php";
                                    ?>
                                </select>
                            </div>
                        </form>
                    </th>
                    <th class="col-1">Prix (DH)</th>
                    <th class="col-1">quantite</th>
                    <th class="col-1">Image</th>
                    <th class="col-2 font-size-small ">
                        <form id="filter-form" action="" method="POST">
                            <div class="input-group mb-3">
                                <button class="btn btn-outline-secondary font-size-small" type="submit" name="search">
                                    <i class="bi bi-search font-size-small"></i>
                                </button>
                                <select class="form-select font-size-small" id="inputGroupSelect02" name="search_ville">
                                    <option selected>ville</option>
                                    <?php
                                        include "../products_globale/selectville.php";
                                    ?>
                                </select>
                            </div>
                        </form>
                    </th>
                    <th class="col-1 d-flex justify-content-center" >Action</th>
                </tr>
            </thead>

            <tbody id="products">
                <?php
                include '../config.php';

                $id_user = $_SESSION['id_user'];    
                // تعريف الاستعلام الأساسي لعرض جميع المنتجات
                $select_pr = "SELECT * FROM `produit`  WHERE `id_user` = '$id_user' ORDER BY id DESC";
    
                // التحقق مما إذا تم إرسال البحث
                if (isset($_POST['search'])) { 
                  $categorie = isset($_POST['search_categorie']) ? $_POST['search_categorie'] : "categorie";
                  $ville = isset($_POST['search_ville']) ? $_POST['search_ville'] : "ville";
    
                  // التحقق من القيم المختارة وبناء الاستعلام
                  if ($categorie == "categorie" && $ville == "ville") {
                      $select_pr = "SELECT * FROM `produit`  WHERE `id_user` = '$id_user' ORDER BY id DESC";
                  } elseif ($categorie !== "categorie" && $ville !== "ville") {
                      $select_pr = "SELECT * FROM `produit` WHERE `categorie` LIKE '$categorie' AND `ville` LIKE '$ville' AND id_user = '$id_user' ORDER BY id DESC";
                  } elseif ($categorie !== "categorie" ) {
                      $select_pr = "SELECT * FROM `produit` WHERE `categorie` LIKE '$categorie' AND `id_user` = '$id_user' ORDER BY id DESC";
                  } elseif ($ville !== "ville") {
                      $select_pr = "SELECT * FROM `produit` WHERE `ville` LIKE '$ville' AND `id_user` = '$id_user' ORDER BY id DESC";
                  }
              }

                $result = mysqli_query($connect, $select_pr);

                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                ?>
                        <form action="includepr.php" method="POST" enctype="multipart/form-data">
                            <tr class="row" id="product">
                                <td class="col-1" hidden><?php echo $row['id_user']; ?></td>
                                <td class="col-2">
                                    <textarea class="form-control font-size-small h-100" name="titre_edit" disabled><?php echo $row['titre']; ?></textarea>
                                </td>
                                <td class="col-2">
                                    <textarea class="form-control font-size-small h-100"  name="description_edit" disabled><?php echo $row['description']; ?></textarea>
                                </td>
                                <td class="col-2">
                                    <select id="select_categorie" class="form-select font-size-small" name="categorie_edit"  disabled>
                                        <option selected><?php echo $row['categorie']; ?></option>
                                        <?php
                                            include "../products_globale/selectcategorie.php";
                                        ?>
                                    </select>
                                </td>
                                <td class="col-1">
                                    <input type="text" class="form-control font-size-small" name="prix_edit" value="<?php echo str_replace(' DH', '', $row['prix']); ?>" disabled>
                                </td>
                                <td class="col-1 h-25">
                                    <input type="text" class="form-control font-size-small" name="quantite_edit" value="<?php echo $row['quantite']; ?>" disabled>
                                    <select id="select_handicraft" class="form-select font-size-small" aria-label="Handicraft Select Options" name="unite_edit" disabled>
                                        <option selected><?php echo $row['unite']; ?></option>
                                        <option value="unite">unité</option>
                                        <option value="piece">piéce</option>
                                        <option value="lot">lot</option>
                                        <option value="litre">litre</option>
                                        <option value="metre">métre</option>
                                    </select>
                                </td>
                                <td class="col-1">
                                    <img src="<?php echo $row['image']; ?>" alt="Image du produit" style="width: 80px;">
                                    <input type="file" class="form-control" name="image_edit" style="font-size: 0.65rem; padding: 2px; height: 30px;" disabled>
                                </td>
                                <td class="col-2">
                                    <select id="select_ville" class="form-select font-size-small" name="ville_edit" >
                                        <option selected><?php echo $row['ville']; ?></option>
                                        <?php
                                            include "../products_globale/selectville.php";
                                        ?>
                                    </select>
                                </td>
                                <td class="col-1 d-flex justify-content-evenly align-items-center" >
                                    <a href="includepr.php?delet=<?php echo $row['id_produit']; ?>" class="text-danger" id="coursel">
                                        <i class="bi bi-trash-fill" title="Supprimer"></i>
                                    </a>
                                    <a type="button" onclick="enableRow(this)" class="text-primary">
                                        <i class="bi bi-arrow-repeat" title="Modifier"></i>
                                    </a>
                                    <button type="submit" name="button_modif" class="btn btn-link" >
                                        <i class="bi bi-pencil-square text-warning" title="Executer"></i>
                                    </button>
                                    <input type="hidden" class="form-control" name="id_hidden" value="<?php echo $row['id_produit']?>">
                                    </td>
                            </tr>
                        </form>
                <?php
                    }
                } else {
                    echo "لا توجد منتجات متاحة";
                }
                ?>
            </tbody>
        </table>
    </div>
</section>
   

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
<!-- Bootstrap JS + Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


<script src="../js/edit_dash_pers.js"></script>
<script src="../js/actualisationpage.js"></script>
<script src="../js/edit_encours.js"></script>

<script src="../js/buttonopenclosed.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  


</body>
</html>
<?php
}
?>