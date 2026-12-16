<?php

class ReviewController extends Controller
{
    /** Affiche le formulaire de publication d'un avis. */
    public function create(int $id): void
    {
        Auth::requireRole(['client']);

        // Récupère la crèmerie.
        $shop = Shop::find($id);

        if (!$shop) {
            $this->notFound();
        }

        // Vérifie si le client a déjà publié un avis.
        $alreadyReviewed = Review::existsForUser($id, Auth::id());

        // Récupère les données conservées avant la redirection.
        $reviewForm = $_SESSION['review_form'][$id] ?? [];
        unset($_SESSION['review_form'][$id]);

        // Affiche le formulaire dans la fiche de la crèmerie.
        $this->render('shops/show', [
            'title'           => $shop['name'],
            'shop'            => $shop,
            'reviews'         => Review::byShop($id),
            'canReview'       => !$alreadyReviewed,
            'alreadyReviewed' => $alreadyReviewed,
            'showReviewForm'  => true,
            'errors'          => $reviewForm['errors'] ?? [],
            'old'             => $reviewForm['old'] ?? [],
            'isFavorite' => Auth::getRole() === 'client' && Favorite::exists(Auth::id(), $id),
        ]);
    }

    /** Enregistre un nouvel avis. */
    public function store(int $id): void
    {
        Auth::requireRole(['client']);

        // Récupère la crèmerie.
        $shop = Shop::find($id);

        if (!$shop) {
            $this->notFound();
        }

        $userId = Auth::id();

        // Vérifie le format de réponse demandé.
        $isJson = ($_POST['format'] ?? '') === 'json';

        // Récupère et valide les données du formulaire.
        [$data, $errors] = $this->validateReviewForm();

        // Vérifie si le client a déjà publié un avis.
        $alreadyReviewed = Review::existsForUser($id, $userId);

        $status = 422;

        if ($alreadyReviewed) {
            $status = 409;
            $errors['general'] = 'Vous avez déjà publié un avis pour cette crèmerie.';
        }

        // Enregistre l'avis si les données sont valides.
        if (!$errors) {
            $reviewId = false;

            try {
                $review = new Review();

                $reviewId = $review->insert([
                    'user_id' => $userId,
                    'shop_id' => $id,
                    'rating'  => (int) $data['rating'],
                    'comment' => $data['text'],
                ]);

                if ($reviewId !== false) {

                    // Retourne les avis actualisés au format JSON.
                    if ($isJson) {
                        $shop = Shop::find($id);
                        $reviews = Review::byShop($id);

                        // Prépare les dates pour l'affichage.
                        foreach ($reviews as $index => $review) {
                            $reviews[$index]['date_iso'] = substr(
                                $review['created_at'], 0, 10
                            );

                            $reviews[$index]['date_formatted'] = date(
                                'd/m/Y', strtotime($review['created_at'])
                            );
                        }

                        $this->json([
                            'reviews' => $reviews,
                            'average_rating' => $shop['average_rating'],
                        ]);

                        return;
                    }

                    // Enregistre le message de confirmation.
                    $_SESSION['flash'] = [
                        'message' => 'Avis publié.',
                    ];

                    // Redirige vers la fiche sans JavaScript.
                    $this->redirect('/shops/' . $id);
                }

                $status = 500;
                $errors['general'] = 'Impossible d’enregistrer votre avis. Veuillez réessayer.';

            } catch (PDOException $e) {
                error_log($e->getMessage());

                $status = 500;

                if ($reviewId !== false) {
                    $errors['general'] = 'Votre avis a été enregistré. Actualisez la page pour le consulter.';
                } else {
                    $errors['general'] = 'Impossible d’enregistrer votre avis. Veuillez réessayer.';
                }
            }
        }

        // Retourne les erreurs au format JSON.
        if ($isJson) {
            $this->json(['errors' => $errors], $status);
            return;
        }

        // Conserve les erreurs et les données du formulaire en session.
        $_SESSION['review_form'][$id] = [
            'errors' => $errors,
            'old' => $data,
        ];

        // Redirige vers le formulaire d'ajout d'un avis.
        $this->redirect('/shops/' . $id . '/reviews/create');
            }

    /** Récupère et valide les données du formulaire d'avis. */
    private function validateReviewForm(): array
    {
        // Vérifie que les champs contiennent des chaînes de caractères.
        $fields = ['rating', 'text'];

        foreach ($fields as $field) {
            if (isset($_POST[$field]) && !is_string($_POST[$field])) {
                $_POST[$field] = '';
            }
        }

        // Récupère les données du formulaire.
        $data = [
            'rating' => trim($_POST['rating'] ?? ''),
            'text'   => trim($_POST['text'] ?? ''),
        ];

        // Vérifie les champs obligatoires et la longueur du commentaire.
        $errors = Validator::validate($data, [
            'rating' => 'required',
            'text'   => 'required|min:1|max:400',
        ]);

        // Vérifie que la note est comprise entre 1 et 5.
        if (!isset($errors['rating'])
            && !preg_match('/^[1-5]$/', $data['rating'])) {
            $errors['rating'] = 'La note doit être comprise entre 1 et 5.';
        }

        return [$data, $errors];
    }
}