<!DOCTYPE html>
<html lang="fr">
<head>
  <?php include("includes/head.php"); ?>
  <title>JonasBrowser – Ménage à domicile à Nantes</title>
</head>
<body>

  <?php include("includes/navbar.php"); ?>

  <section class="hero">
    <div class="container">
      <div class="row align-items-center g-5">
 
        <!-- Texte -->
        <div class="col-lg-6">
          <div class="badge-zone">
            <i class="bi bi-geo-alt-fill"></i> Nantes &amp; Loire-Atlantique
          </div>
 
          <h1>
            Votre maison,<br/>
            toujours propre<br/>
            sans effort.
          </h1>
 
          <p class="mt-3">
            JonasBrowser intervient chez vous pour le ménage, le repassage,
            l'aide aux courses et l'entretien régulier — dans tout le 44,
            selon votre emploi du temps.
          </p>
 
          <div class="d-flex gap-3 flex-wrap mt-4">
            <a href="contact.php#devis" class="btn-principal">
              <i class="bi bi-calendar2-check"></i> Devis gratuit
            </a>
            <a href="tel:+33240000000" class="btn-contour">
              <i class="bi bi-telephone"></i> 02 40 00 00 00
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
 
  <div class="presta">
  <section class="py-5">
    <div class="container">

        <div class="text-center mb-5">
          <p class="label-section">Ce que nous faisons</p>
          <h2 class="titre-section">Nos prestations</h2>
          <p class="desc-section mx-auto">
            Des équipes professionnelles qui interviennent chez vous selon votre planning.
          </p>
        </div>
      
      <div class="row g-4">
 
        <div class="col-sm-6 col-lg-3">
          <div class="carte-service">
            <h3>Ménage</h3>
            <p>Entretien complet de votre domicile selon la durée convenue.</p>
            <a href="services.php" class="d-inline-flex align-items-center gap-1 mt-2">
              En savoir plus <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
 
        <div class="col-sm-6 col-lg-3">
          <div class="carte-service">
            <h3>Repassage</h3>
            <p>Vos vêtements repassés avec soin, dans le respect de chaque tissu.</p>
            <a href="services.php" class="d-inline-flex align-items-center gap-1 mt-2">
              En savoir plus <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
 
        <div class="col-sm-6 col-lg-3">
          <div class="carte-service">
            <h3>Aide aux courses</h3>
            <p>Courses effectuées et livrées rapidement, puis rangées chez vous.</p>
            <a href="services.php" class="d-inline-flex align-items-center gap-1 mt-2">
              En savoir plus <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
 
        <div class="col-sm-6 col-lg-3">
          <div class="carte-service">
            <h3>Entretien régulier</h3>
            <p>Contrat sur mesure avec passages hebdomadaires ou bi-mensuels.</p>
            <a href="services.php" class="d-inline-flex align-items-center gap-1 mt-2">
              En savoir plus <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
 
      </div>
    </div>
  </section>
  </div>
 
  <!-- avis clients-->
  <section class="section-avis py-5">
    <div class="container">
 
      <div class="text-center mb-5">
        <h2 class="titre-section">Ils nous font confiance</h2>
      </div>
 
      <div class="row g-4">
 
        <div class="col-md-4">
          <div class="carte-avis">
            <div class="etoiles">★★★★★</div>
            <p>« Avis client »</p>
            <div class="d-flex align-items-center gap-2 mt-3">
              <div>
                <strong>Marie F.</strong><br/>
                <small>Particulier · Nantes</small>
              </div>
            </div>
          </div>
        </div>
 
        <div class="col-md-4">
          <div class="carte-avis">
            <div class="etoiles">★★★★★</div>
            <p>« Avis client »</p>
            <div class="d-flex align-items-center gap-2 mt-3">
              <div>
                <strong>Jean-Pierre B.</strong><br/>
                <small>Senior · Saint-Herblain</small>
              </div>
            </div>
          </div>
        </div>
 
        <div class="col-md-4">
          <div class="carte-avis">
            <div class="etoiles">★★★★★</div>
            <p>« Avis client »</p>
            <div class="d-flex align-items-center gap-2 mt-3">
              <div>
                <strong>Sophie C.</strong><br/>
                <small>Cabinet médical · Rezé</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
 
  <?php include("includes/footer.php"); ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 
</body>
</html>