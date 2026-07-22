<div class="page-title">
  <div>
    <h1>Panier</h1>
    <p>Modifiez les quantit&eacute;s, retirez des articles ou validez votre commande.</p>
  </div>
  <button class="btn btn-outline-danger" type="button" data-clear-cart>Vider le panier</button>
</div>

<div class="panel">
  <div id="cartPage"></div>
</div>

<div class="d-flex flex-column flex-sm-row justify-content-between gap-2 mt-3">
  <a class="btn btn-outline-primary" href="<?= e(url('/products')) ?>">Continuer mes achats</a>
  <a class="btn btn-primary btn-lg" href="<?= e(url('/checkout')) ?>">Passer &agrave; la commande</a>
</div>
