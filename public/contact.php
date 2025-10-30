<?php require_once __DIR__ . '/../includes/header.php'; ?>
<div class="container my-5">
  <div class="text-center mb-5">
    <h1 class="fw-bold text-brand"><i class="fa-solid fa-phone"></i>Entre em Contato</h1>
    <p class="text-muted">Tem alguma dúvida ou sugestão? Envie-nos uma mensagem e retornaremos em breve.</p>
    <hr style="color:orange;border:2px solid orange;">
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-8">
      <form method="post" action="#" class="row g-4 p-4 shadow rounded-4 bg-light">
  <div class="col-md-6">
    <label class="form-label fw-semibold">
      <i class="fas fa-user me-2 text-secondary"></i> Nome
    </label>
    <input type="text" class="form-control form-control-lg rounded-3 border-0 shadow-sm" placeholder="Seu nome" required>
  </div> 

  <div class="col-md-6">
    <label class="form-label fw-semibold">
      <i class="fas fa-envelope me-2 text-secondary"></i> E-mail
    </label>
    <input type="email" class="form-control form-control-lg rounded-3 border-0 shadow-sm" placeholder="seuemail@exemplo.com" required>
  </div>

  <div class="col-12">
    <label class="form-label fw-semibold">
      <i class="fas fa-comment-dots me-2 text-secondary"></i> Mensagem
    </label>
    <textarea class="form-control form-control-lg rounded-3 border-0 shadow-sm" rows="5" placeholder="Escreva sua mensagem..." required></textarea>
  </div>

  <div class="col-12 text-center">
    <button class="btn btn-brand px-5 py-2 rounded-pill fw-semibold shadow-lg transition" style="transition: 0.3s;">
      <i class="fas fa-paper-plane me-2"></i> Enviar Mensagem
    </button>
  </div>
</form>

    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
 