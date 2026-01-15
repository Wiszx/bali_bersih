<?= $this->extend('layout/master') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <h1 class="page-title">
            <i class="fas fa-leaf text-success me-2"></i>
            Test Layout Master
        </h1>
        <div class="card">
            <div class="card-body">
                <h5>✅ Layout OK!</h5>
                <p>Tema hijau Bali Bersih siap digunakan 🚀</p>
                <a href="<?= base_url('testdb') ?>" class="btn btn-primary">
                    <i class="fas fa-database me-2"></i>Test Database
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
