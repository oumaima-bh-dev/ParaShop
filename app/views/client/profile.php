<div class="page-title">
  <div>
    <h1>Mon profil</h1>
    <p>Consultez et modifiez vos informations personnelles.</p>
  </div>
</div>

<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="panel">
      <form method="post" action="<?= e(url('/profile')) ?>">
        <?= csrf_input() ?>
        <div class="mb-3">
          <label class="form-label">Nom</label>
          <input class="form-control" name="name" value="<?= e($profile['name'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input class="form-control" type="email" name="email" value="<?= e($profile['email'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">T&eacute;l&eacute;phone</label>
          <input class="form-control" name="phone" value="<?= e($profile['phone'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Adresse</label>
          <textarea class="form-control" name="address" rows="4" required><?= e($profile['address'] ?? '') ?></textarea>
        </div>
        <button class="btn btn-primary">Enregistrer</button>
      </form>
    </div>
  </div>
</div>
