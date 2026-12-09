
<?php

// Mengambil seluruh data pengguna dari database.
$users = $db->getAllUsers();

?>

<div class="admin-container">

    <div class="admin-heading">
        <h2>Manajemen Pengguna</h2>
        <p>Daftar akun pengguna yang terdaftar dalam sistem.</p>
    </div>

    <div class="admin-summary">
        <div>
            <span>Total Pengguna</span>
            <strong><?= count($users) ?></strong>
        </div>
    </div>

    <div class="admin-table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Role</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($users)): ?>

                    <?php foreach ($users as $index => $user): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td>
                                <?= htmlspecialchars($user["nama"]) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($user["email"]) ?>
                            </td>
                            <td>
                                <span class="admin-role <?= $user["role"] === "admin" ? "is-admin" : "is-user" ?>">
                                    <?= htmlspecialchars(ucfirst($user["role"])) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" style="text-align: center;">
                            Belum ada data pengguna.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
