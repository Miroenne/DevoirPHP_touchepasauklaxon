<?php

namespace App\Controllers;

use App\DTO\TripDetails;
use App\Services\{UserService, AgencyService, TripService};
use App\Exceptions\{
    UnthorizedException,
    ForbiddenException,
    ResourceNotFoundException,
    InvalidArgumentException,
    InvalidCredentialsException,
    ExceptionSerialize
};
use App\Models\{User, Trip, Agency};
use DateTimeImmutable;

class ViewController
{
    protected ExceptionSerialize $serialize;

    private const VIEW_PATH = __DIR__ . '/../Views/';

    private function render(string $view, array $data = []): string
    {
        $__file = self::VIEW_PATH . $view . '.php';

        if (!is_file($__file)) {
            throw new \RuntimeException("View was not found : $view");
        }

        ob_start();
        try {
            (static function (string $__file, array $__data): void {
                extract($__data, EXTR_SKIP);
                require $__file;
            })($__file, $data);
            return ob_get_contents();
        } finally {
            ob_end_clean();
        }
    }

    private function userCheck(): ?User
    {
        $userId = $_SESSION['userId'] ?? null;
        $currentUser = null;

        if ($userId === null) {
            return null;
        }


        try {
            return $currentUser = (new UserService())->findByIdService($userId, $userId);
        } catch (ResourceNotFoundException) {
            unset($_SESSION['userId'], $_SESSION['csrfToken']);
            return null;
        }
    }



    public function dashboard(): string
    {
        $currentUser = $this->userCheck();

        return $this->render('dashboard', [
            'trips' => (new TripService())->findAvailablesTripsService(),
            'agencies' => (new AgencyService())->findAllService(),
            'currentUser' => $currentUser,
            'displayType' => 'trips',
            'caption' => 'Trajets proposés'
        ]);
    }

    public function tripModalValidate(): string
    {
        $currentUser = $this->userCheck();
        $displayType = $_POST['displayType'];

        if (!$currentUser) {
            return $this->render('dashboard', [
                'trips' => (new TripService())->findAvailablesTripsService(),
                'currentUser' => $currentUser,
                'flash' => ['type' => 'light', 'message' => 'Une connexion est requise'],
                'displayType' => $displayType,
            ]);
        }

        $trip = new Trip(
            id: (int) $_POST['tripId'],
            authorId: $_POST['authorId'],
            fromAgencyId: $_POST['fromAgency'],
            toAgencyId: $_POST['toAgency'],
            departureAt: new DateTimeImmutable($_POST['departureAt']),
            arrivalAt: new DateTimeImmutable($_POST['arrivalAt']),
            totalPlaces: (int) $_POST['totalPlaces'],
            availablePlaces: (int) $_POST['availablePlaces'],
        );

        $service = new TripService();

        try {
            if ($_POST['tripId'] === '') {
                $service->createService($trip, $currentUser->getId());
            } else {
                $service->updateService($trip, $currentUser->getId());
            }
            $message = $_POST['flashMessage'];
        } catch (\RuntimeException $e) {
            $message = match (true) {
                $e instanceof InvalidCredentialsException,
                $e instanceof UnthorizedException => "Connexion requise",
                $e instanceof ForbiddenException => "Action réservée aux administrateurs ou à l'auteur",
                $e instanceof InvalidArgumentException => "Entrée(s) invalide(s)",
                $e instanceof ResourceNotFoundException => "Trajet introuvable",
                default => "Une erreur est survenue, enregistrement impossible",
            };
        }





        if ($_POST['data'] === 'trips') {
            return $this->render('dashboard', [
                'trips' => (new TripService())->findAllService(),
                'currentUser' => $currentUser,
                'flash' => ['type' => 'light', 'message' => $message],
                'displayType' => $displayType,
                'caption' => 'Liste des trajets'
            ]);
        }

        return $this->render('dashboard', [
            'trips' => (new TripService())->findAvailablesTripsService(),
            'currentUser' => $currentUser,
            'flash' => ['type' => 'light', 'message' => $message],
            'displayType' => $displayType,
            'caption' => 'Trajets proposés'
        ]);
    }

    public function agencyModalValidate(): string
    {
        $currentUser = $this->userCheck();

        if (!$currentUser) {
            return $this->render('dashboard', [
                'trips' => (new TripService())->findAvailablesTripsService(),
                'currentUser' => $currentUser,
                'flash' => ['type' => 'light', 'message' => 'Une connexion est requise'],
                'displayType' => 'trips',
            ]);
        }

        $agency = new Agency(
            id: (int) $_POST['agencyId'],
            name: $_POST['agencyName']
        );

        if ($currentUser->getIsAdmin() !== true) {
            return $this->render('dashboard', [
                'trips' => (new TripService())->findAvailablesTripsService(),
                'currentUser' => $currentUser,
                'flash' => ['type' => 'light', 'message' => 'Action réservé aux administrateurs'],
                'displayType' => 'trips',
            ]);
        }

        try {
            if (!$_POST['create']) {
                (new AgencyService())->updateService($agency, $currentUser->getId());
            } else {
                (new AgencyService())->createService($agency, $currentUser->getId());
            }
            $message = $_POST['flashMessage'];
        } catch (\RuntimeException $e) {
            $message = match (true) {
                $e instanceof InvalidCredentialsException,
                $e instanceof UnthorizedException => 'Connexion requise',
                $e instanceof ForbiddenException => 'Action réservée aux administrateurs',
                $e instanceof InvalidArgumentException => "Le nom de l'agence est invalide",
                $e instanceof ResourceNotFoundException => 'Agence introuvable ou aucune modification apportée',
                $e instanceof \PDOException && $e->getCode() === '23000'
                => 'Une agence porte déjà ce nom',
                default => 'Une erreur est survenue, enregistrement impossible',
            };
        }

        return $this->render('dashboard', [
            'agencies' => (new AgencyService())->findAllService(),
            'currentUser' => $currentUser,
            'displayType' => 'agencies',
            'flash' => ['type' => 'light', 'message' => $message]
        ]);
    }

    public function test(): string
    {
        return $this->render('test');
    }

    public function login(): string
    {
        return $this->render('login');
    }

    public function users(): string
    {
        $currentUser = $this->userCheck();

        if ($currentUser === null) {
            return $this->render('dashboard', [
                'flash' => ['type' => 'light', 'message' => 'Vous devez être connecté pour consulter la liste des utilisateurs.'],
                'trips' => (new TripService())->findAvailablesTripsService(),
                'displayType' => 'trips'
            ]);
        }

        $userId = $currentUser->getId();

        if ($currentUser->getIsAdmin() !== true) {
            return $this->render('dashboard', [
                'flash' => [
                    'type' => 'light',
                    'message' => 'Accès réservé aux administrateurs.'
                ],
                'currentUser' => $currentUser,
                'trips' => (new TripService())->findAvailablesTripsService(),
                'displayType' => 'trips'
            ]);
        }

        return $this->render('dashboard', [
            'users' => (new UserService())->findAllService($userId),
            'currentUser' => $currentUser,
            'displayType' => 'users'
        ]);
    }

    public function trips(): string
    {
        $currentUser = $this->userCheck();

        if ($currentUser === null) {
            return $this->render('dashboard', [
                'flash' => ['type' => 'light', 'message' => "Vous devez être connecté pour consulter l'ensemble des trajets."],
                'trips' => (new TripService())->findAvailablesTripsService(),
                'displayType' => 'trips',
                'caption' => 'Trajets proposés'
            ]);
        }

        $userId = $currentUser->getId();

        if ($currentUser->getIsAdmin() !== true) {
            return $this->render('dashboard', [
                'flash' => [
                    'type' => 'light',
                    'message' => 'Accès réservé aux administrateurs.'
                ],
                'currentUser' => $currentUser,
                'trips' => (new TripService())->findAvailablesTripsService(),
                'displayType' => 'trips',
                'caption' => 'Trajets proposés'
            ]);
        }

        return $this->render('dashboard', [
            'trips' => (new TripService())->findAllService($userId),
            'agencies' => (new AgencyService())->findAllService(),
            'currentUser' => $currentUser,
            'displayType' => 'trips',
            'caption' => "Liste des trajets"
        ]);
    }

    public function agencies(): string
    {
        $currentUser = $this->userCheck();

        if ($currentUser === null) {
            return $this->render('dashboard', [
                'flash' => ['type' => 'light', 'message' => 'Vous devez être connecté pour consulter la liste des agences.'],
                'trips' => (new TripService())->findAvailablesTripsService(),
                'displayType' => 'trips'
            ]);
        }

        $userId = $currentUser->getId();

        if ($currentUser->getIsAdmin() !== true) {
            return $this->render('dashboard', [
                'flash' => [
                    'type' => 'light',
                    'message' => 'Accès réservé aux administrateurs.'
                ],
                'currentUser' => $currentUser,
                'trips' => (new TripService())->findAvailablesTripsService(),
                'displayType' => 'trips'
            ]);
        }

        return $this->render('dashboard', [
            'agencies' => (new AgencyService())->findAllService($userId),
            'currentUser' => $currentUser,
            'displayType' => 'agencies'
        ]);
    }

    public function loginSubmit(): string
    {
        $service = new UserService();
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        try {
            $connect = $service->login($email, $password);

            session_regenerate_id(true);

            $_SESSION['userId'] = $connect['user']->getId();
            $_SESSION['csrfToken'] = $connect['csrfToken'];

            header('Location: /');
            exit;
        } catch (InvalidCredentialsException $e) {
            return $this->render('login', ['error' => 'Email ou mot de passe incorrect']);
        }
    }

    public function logoutSubmit(): string
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $p['path'],
                    'domain' => $p['domain'],
                    'secure' => $p['secure'],
                    'httponly' => $p['httponly'],
                    'samesite' => $p['samesite']
                ]
            );
        }

        session_destroy();
        header('Location: /');
        exit;
    }

    public function deleteTrip(): string
    {
        $currentUser = $this->userCheck();
        $trip = (new TripService())->findByIdService($_POST['tripId']);
        $authorId = $trip->author->getId();

        if (!$currentUser) {
            return $this->render('dashboard', [
                'flash' => [
                    'type' => 'light',
                    'message' => 'Connexion requise'
                ],
                'currentUser' => $currentUser,
                'trips' => (new TripService())->findAvailablesTripsService(),
                'displayType' => 'trips',
                'caption' => "Pour obtenir plus d'informations sur un trajet, veuillez vous connecter"
            ]);
        }

        if ($currentUser->getIsAdmin() !== true || $currentUser->getId() !== $authorId) {
            return $this->render('dashboard', [
                'flash' => [
                    'type' => 'light',
                    'message' => "Accès réservé aux administrateurs ou à l'auteur du trajet."
                ],
                'currentUser' => $currentUser,
                'trips' => (new TripService())->findAvailablesTripsService(),
                'displayType' => 'trips',
                'caption' => 'Trajets proposés'
            ]);
        }

        try {
            (new TripService())->deleteService($_POST['tripId'], $currentUser->getId());
            $message = 'Trajet supprimé avec succès';
        } catch (\RuntimeException $e) {
            $message = match (true) {
                $e instanceof UnthorizedException => 'Connexion requise',
                $e instanceof ForbiddenException => "Réservé à l'auteur du trajet ou aux administrateurs",
                $e instanceof ResourceNotFoundException => 'Trajet introuvable, suppression impossible',
                default => 'Une erreur est survenue, suppression impossible',
            };
        }

        if ($currentUser->getIsAdmin() !== true) {
            return $this->render('dashboard', [
                'trips' => (new TripService())->findAvailablesTripsService(),
                'agencies' => (new AgencyService())->findAllService(),
                'currentUser' => $currentUser,
                'displayType' => 'trips',
                'caption' => "Trajets proposés"
            ]);
        }

        return $this->render('dashboard', [
            'trips' => (new TripService())->findAllService($currentUser->getId()),
            'agencies' => (new AgencyService())->findAllService(),
            'currentUser' => $currentUser,
            'displayType' => 'trips',
            'caption' => "Liste des trajets"
        ]);
    }

    public function deleteAgency(): string
    {
        $currentUser = $this->userCheck();

        if (!$currentUser) {
            return $this->render('dashboard', [
                'flash' => [
                    'type' => 'light',
                    'message' => 'Connexion requise'
                ],
                'currentUser' => $currentUser,
                'trips' => (new TripService())->findAvailablesTripsService(),
                'displayType' => 'trips',
                'caption' => "Pour obtenir plus d'informations sur un trajet, veuillez vous connecter"
            ]);
        }

        if ($currentUser->getIsAdmin() !== true) {
            return $this->render('dashboard', [
                'flash' => [
                    'type' => 'light',
                    'message' => 'Accès réservé aux administrateurs.'
                ],
                'currentUser' => $currentUser,
                'trips' => (new TripService())->findAvailablesTripsService(),
                'displayType' => 'trips',
                'caption' => 'Trajets proposés'
            ]);
        }

        try {
            (new AgencyService())->deleteService((int) ($_POST['agencyId'] ?? 0), $currentUser->getId());
            $message = 'Agence supprimée avec succès';
        } catch (\RuntimeException $e) {
            $message = match (true) {
                $e instanceof UnthorizedException => 'Connexion requise',
                $e instanceof ForbiddenException => 'Action réservée aux administrateurs',
                $e instanceof ResourceNotFoundException => 'Agence introuvable, suppression impossible',
                $e instanceof \PDOException && $e->getCode() === '23000'
                => 'Agence utilisée par un ou plusieurs trajets, suppression impossible',
                default => 'Une erreur est survenue, suppression impossible',
            };
        }

        return $this->render('dashboard', [
            'agencies' => (new AgencyService())->findAllService(),
            'currentUser' => $currentUser,
            'displayType' => 'agencies',
            'flash' => ['type' => 'light', 'message' => $message]
        ]);
    }
}
