<div class="main">

<style>
    .topbar{
        background-color: black;
        color: whitesmoke;
    }

    @media (max-width: 600px) {
        .page-title{
            font-size: 15px;
        }

        .user-info{
            font-size: 10px;
        }
    }
</style>

<div class="topbar">

    <h2 class="page-title">
        <?= isset($pageTitle) ? $pageTitle : "Dashboard"; ?>
    </h2>

    <div class="d-flex align-items-center gap-3">

        <div class="user-info">
            <h6><?= $_SESSION['nama']; ?></h6>
            <span><?= ucfirst($_SESSION['role']); ?></span>
        </div>

        <i class="bi bi-list menu-toggle" id="menuToggle"></i>

    </div>

</div>