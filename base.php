<?php
require __DIR__ . '/fpdf/fpdf.php'; // 📌 Chemin sécurisé vers FPDF

try {
    $bdd = new PDO('mysql:host=localhost;dbname=base;charset=utf8', 'root', '');
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("❌ Erreur connexion : " . $e->getMessage());
}

header("Content-Type: text/html; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $Nom            = isset($_POST['Nom']) ? trim($_POST['Nom']) : '';
    $Prenom         = isset($_POST['Prenom']) ? trim($_POST['Prenom']) : '';
    $Anne_naissance = isset($_POST['Anne_naissance']) ? trim($_POST['Anne_naissance']) : '';
    $Lieu_naissance = isset($_POST['Lieu_naissance']) ? trim($_POST['Lieu_naissance']) : '';
    $Contact        = isset($_POST['Contact']) ? trim($_POST['Contact']) : '';

    if (!empty($Nom) && !empty($Contact)) {
        // Insertion en BDD
        $stmt = $bdd->prepare("INSERT INTO utilisateur (Nom, Prenom, Anne_naissance, Lieu_naissance, Contact) 
                                VALUES (:Nom, :Prenom, :Anne_naissance, :Lieu_naissance, :Contact)");
        $stmt->execute([
            ':Nom'            => $Nom,
            ':Prenom'         => $Prenom,
            ':Anne_naissance' => $Anne_naissance,
            ':Lieu_naissance' => $Lieu_naissance,
            ':Contact'        => $Contact
        ]);

        // Vérifier si l'utilisateur veut télécharger en PDF
        if (isset($_POST['telecharger_pdf'])) {
            class PDF extends FPDF {
                function header() {
                    $this->SetFont('Arial','B',14);
                    $this->Cell(0,10,utf8_decode('📋 Fiche d\'inscription'),0,1,'C');
                    $this->Ln(5);
                }
            }

            $pdf = new PDF();
            $pdf->AddPage();
            $pdf->SetFont('Arial','',12);

            $pdf->Cell(50,10,'Nom',1,0);
            $pdf->Cell(0,10,utf8_decode($Nom),1,1);

            $pdf->Cell(50,10,'Prénom',1,0);
            $pdf->Cell(0,10,utf8_decode($Prenom),1,1);

            $pdf->Cell(50,10,'Année naissance',1,0);
            $pdf->Cell(0,10,utf8_decode($Anne_naissance),1,1);

            $pdf->Cell(50,10,'Lieu naissance',1,0);
            $pdf->Cell(0,10,utf8_decode($Lieu_naissance),1,1);

            $pdf->Cell(50,10,'Contact',1,0);
            $pdf->Cell(0,10,utf8_decode($Contact),1,1);

            $pdf->Output('D', 'Fiche_'.$Nom.'.pdf'); // Téléchargement direct
            exit;
        }

        // Affichage tableau HTML
        echo '
        <div style="padding:20px; background:#fdfdfd; border:1px solid #ddd; border-radius:8px; max-width:600px; font-family:Arial, sans-serif; margin:auto;">
            <h2 style="text-align:center; color:#2e7d32; margin-bottom:20px;">📋 Fiche d\'inscription</h2>
            <table style="width:100%; border-collapse:collapse; font-size:15px;">
                <thead>
                    <tr style="background:#2e7d32; color:white;">
                        <th style="padding:10px; text-align:left; width:40%;">Champ</th>
                        <th style="padding:10px; text-align:left;">Valeur</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="background:#f9f9f9;">
                        <td style="padding:8px; border:1px solid #ccc;"><strong>Nom</strong></td>
                        <td style="padding:8px; border:1px solid #ccc;">' . htmlspecialchars($Nom) . '</td>
                    </tr>
                    <tr>
                        <td style="padding:8px; border:1px solid #ccc;"><strong>Prénom</strong></td>
                        <td style="padding:8px; border:1px solid #ccc;">' . htmlspecialchars($Prenom) . '</td>
                    </tr>
                    <tr style="background:#f9f9f9;">
                        <td style="padding:8px; border:1px solid #ccc;"><strong>Année de naissance</strong></td>
                        <td style="padding:8px; border:1px solid #ccc;">' . htmlspecialchars($Anne_naissance) . '</td>
                    </tr>
                    <tr>
                        <td style="padding:8px; border:1px solid #ccc;"><strong>Lieu de naissance</strong></td>
                        <td style="padding:8px; border:1px solid #ccc;">' . htmlspecialchars($Lieu_naissance) . '</td>
                    </tr>
                    <tr style="background:#f9f9f9;">
                        <td style="padding:8px; border:1px solid #ccc;"><strong>Contact</strong></td>
                        <td style="padding:8px; border:1px solid #ccc;">' . htmlspecialchars($Contact) . '</td>
                    </tr>
                </tbody>
            </table>
            <div style="text-align:center; margin-top:20px;">
                <form method="post">
                    <input type="hidden" name="Nom" value="' . htmlspecialchars($Nom) . '">
                    <input type="hidden" name="Prenom" value="' . htmlspecialchars($Prenom) . '">
                    <input type="hidden" name="Anne_naissance" value="' . htmlspecialchars($Anne_naissance) . '">
                    <input type="hidden" name="Lieu_naissance" value="' . htmlspecialchars($Lieu_naissance) . '">
                    <input type="hidden" name="Contact" value="' . htmlspecialchars($Contact) . '">
                    <button type="submit" name="telecharger_pdf" style="padding:10px 20px; background:#2e7d32; color:white; border:none; border-radius:5px; cursor:pointer;">
                        📥 Télécharger en PDF
                    </button>
                </form>
            </div>
        </div>';
    } else {
        echo "⚠️ Nom et Contact sont obligatoires.";
    }
}
?>
