<?php
declare(strict_types=1);
namespace Mini\Controllers;

use Mini\Core\Controller;
use Mini\Models\Produit;

final class PanierController extends Controller
{
    // Affiche le panier
    public function index(): void
    {
        // Récupère le panier de la session (tableau vide si inexistant)
        // Format : [id_produit => quantite, id_produit => quantite]
        $panier = $_SESSION['panier'] ?? [];
        
        $panierDetails = [];
        $total = 0;

        foreach ($panier as $id => $qty) {
            $product = Produit::findById((int)$id);
            if ($product) {
                $subtotal = $product['prix'] * $qty;
                $total += $subtotal;
                
                // On ajoute les infos complètes pour la vue
                // Note : on change le dossier de vue vers 'panier'
                $panierDetails[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'subtotal' => $subtotal
                ];
            }
        }

        $this->render('panier', [
            'cartItems' => $panierDetails,
            'total' => $total
        ]);
    }

    // Ajoute un produit au panier
    public function add(): void
    {
        // On vérifie qu'on a bien reçu un ID
        if (isset($_POST['id_produit'])) {
            $id = (int)$_POST['id_produit'];
            
            // Initialise le panier si nécessaire
            if (!isset($_SESSION['panier'])) {
                $_SESSION['panier'] = [];
            }

            // Si le produit est déjà dedans, on augmente la quantité
            if (isset($_SESSION['panier'][$id])) {
                $_SESSION['panier'][$id]++;
            } else {
                $_SESSION['panier'][$id] = 1;
            }
        }
        
        // Redirection vers la page du panier
        header('Location: ' . BASE_URL . '/panier');
        exit;
    }

    // Vide le panier
    public function clear(): void
    {
        unset($_SESSION['panier']);
        header('Location: ' . BASE_URL . '/panier');
        exit;
    }
}