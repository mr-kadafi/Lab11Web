<?php

// Mengambil informasi pengguna dari session.
$user = $auth->user();

// Mengambil inisial nama pengguna.
$initial = strtoupper(substr($user["nama"], 0, 1));

?>

<div class="profile-container">

    <div class="profile-header">
        <div class="profile-avatar">
            <?= htmlspecialchars($initial) ?>
        </div>

        <h2><?= htmlspecialchars($user["nama"]) ?></h2>

        <p class="profile-subtitle">
            Profil dan informasi akun pengguna
        </p>

        <span class="profile-role">
            <?= htmlspecialchars(ucfirst($user["role"])) ?>
        </span>
    </div>

    <div class="profile-divider"></div>

    <div class="profile-information">

        <div class="profile-item">
            <span class="profile-label">Nama Lengkap</span>
            <p><?= htmlspecialchars($user["nama"]) ?></p>
        </div>

        <div class="profile-item">
            <span class="profile-label">Alamat Email</span>
            <p><?= htmlspecialchars($user["email"]) ?></p>
        </div>

        <div class="profile-item">
            <span class="profile-label">Role Pengguna</span>
            <p><?= htmlspecialchars(ucfirst($user["role"])) ?></p>
        </div>

    </div>
</div>