<!DOCTYPE html>
<html lang="fr">
<head>
  <?php include("includes/head.php"); ?>
  <title>Contact & Devis – JonasBrowser</title>
</head>
<body>
 
  <?php include("includes/navbar.php"); ?>
 
  <section class="hero-page">
    <div class="container text-center">
      <p class="label-section">On est là pour vous</p>
      <h1 class="titre-section">Contact &amp; Devis gratuit</h1>
      <p class="desc-section mx-auto">
        Remplissez le formulaire ou appelez-nous directement.
      </p>
    </div>
  </section>
 
 
  <!-- info + formulaire-->
  <section class="py-5" id="devis">
    <div class="container">
      <div class="row g-5 align-items-start">
 
        <!-- Infos de contact-->
        <div class="col-lg-4">
          <div class="info-contact">
            <h4 class="mb-4">Nos coordonnées</h4>
 
            <div class="d-flex gap-3 mb-4">
              <div>
                <p class="mb-0">Téléphone</p>
                <strong>02 40 00 00 00</strong>
                <p class="mb-0">Lun–Ven, 8h–19h</p>
              </div>
            </div>
 
            <div class="d-flex gap-3 mb-4">
              <div>
                <p class="mb-0">Email</p>
                <strong>contact@jonasbrowser.fr</strong>
                <p class="mb-0">Réponse sous 24h</p>
              </div>
            </div>
 
            <div class="d-flex gap-3 mb-4">
              <div>
                <p class="mb-0">Adresse</p>
                <strong">Nantes, 44000</strong>
                <p class="mb-0">Loire-Atlantique</p>
              </div>
            </div>
 
            <div class="d-flex gap-3">
              <div>
                <p class="mb-0"">Horaires</p>
                <strong>Lun–Ven · 8h–19h</strong>
              </div>
            </div>
 
          </div>
        </div>
 
        <!--formulaire-->
        <div class="col-lg-8">
          <div class="boite-devis">
            <h3 class="mb-4">Votre demande de devis</h3>
            <div class="row g-3">
 
              <div class="col-sm-6">
                <label class="form-label">Prénom <span>*</span></label>
                <input type="text" class="form-control" placeholder="Prénom" />
              </div>
 
              <div class="col-sm-6">
                <label class="form-label">Nom <span>*</span></label>
                <input type="text" class="form-control" placeholder="Nom" />
              </div>
 
              <div class="col-12">
                <label class="form-label">Entreprise <span>(optionnel)</span></label>
                <input type="text" class="form-control" placeholder="Nom de votre société" />
              </div>
 
              <div class="col-sm-6">
                <label class="form-label">Email <span>*</span></label>
                <input type="email" class="form-control" placeholder="Email" />
              </div>
 
              <div class="col-sm-6">
                <label class="form-label">Téléphone <span>*</span></label>
                <input type="tel" class="form-control" placeholder="Téléphone" />
              </div>
 
              <div class="col-12">
                <label class="form-label">Adresse d'intervention <span>*</span></label>
                <input type="text" class="form-control" placeholder="Adresse" />
              </div>
 
              <div class="col-sm-6">
                <label class="form-label">Type d'intervention <span>*</span></label>
                <select class="form-select">
                  <option value="">Choisir…</option>
                  <option>Ménage</option>
                  <option>Repassage</option>
                  <option>Aide aux courses</option>
                  <option>Entretien régulier</option>
                </select>
              </div>
 
              <div class="col-sm-6">
                <label class="form-label">Fréquence souhaitée</label>
                <select class="form-select">
                  <option value="">Choisir…</option>
                  <option>Ponctuel</option>
                  <option>Hebdomadaire</option>
                  <option>Bi-hebdomadaire</option>
                  <option>Mensuel</option>
                </select>
              </div>
 
              <div class="col-12">
                <label class="form-label">Message / Précisions</label>
                <textarea class="form-control" rows="4" placeholder="Décrivez votre besoin, vos disponibilités, la superficie du logement…"></textarea>
              </div>
 
              <div class="col-4">
                <button type="button" id="btnDevis" class="btn-principal w-100 justify-content-center">
                  <i class="bi bi-send"></i> Envoyer ma demande
                </button>
              </div>
 
            </div>
          </div>
          <div id="resultatDevis" class="mt-4"></div>
        </div>
 
      </div>
    </div>
  </section>
 
 
  <!-- zone d'intervention-->
  <div class="intervention">
  <section class="py-5">
    
    <div class="container">
      <div class="row align-items-start g-5">
        
 
        <div class="col-lg-5">
          <div class="carte-map">
            <span></span>
            <p>Nantes, Loire-Atlantique</p>
            <small>Carte interactive</small>
          </div>
        </div>
 
        <div class="col-lg-7">
          <p class="label-section">Périmètre</p>
          <h2 class="titre-section">Zone d'intervention</h2>
          <p>
            Basés à Nantes, nous intervenons dans tout le département de la Loire-Atlantique.
            Pas de frais de déplacement pour les communes en zone principale.
          </p>
          <div class="mt-3">
            <span class="pill-ville">Nantes</span>
            <span class="pill-ville">Saint-Herblain</span>
            <span class="pill-ville">Rezé</span>
            <span class="pill-ville">Orvault</span>
          </div>
        </div>
     
 
      </div>
    </div>
  </section>
  </div>
  <?php include("includes/footer.php"); ?>
 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>