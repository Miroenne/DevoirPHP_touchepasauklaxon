<?php

namespace App\Controllers;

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
        if ($_POST['tripId'] === '') {
            $service->createService($trip, $currentUser->getId());
        } else {
            $service->updateService($trip, $currentUser->getId());
        }




        if ($_POST['data'] === 'trips') {
            return $this->render('dashboard', [
                'trips' => (new TripService())->findAllService(),
                'currentUser' => $currentUser,
                'flash' => ['type' => 'light', 'message' => $_POST['flashMessage']],
                'displayType' => $displayType,
                'caption' => 'Liste des trajets'
            ]);
        }

        return $this->render('dashboard', [
            'trips' => (new TripService())->findAvailablesTripsService(),
            'currentUser' => $currentUser,
            'flash' => ['type' => 'light', 'message' => $_POST['flashMessage']],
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

        if (!$_POST['create']) {
            try {
                (new AgencyService)->updateService($agency, $currentUser->getId());

                return $this->render('dashboard', [
                    'agencies' => (new AgencyService())->findAllService($currentUser->getId()),
                    'currentUser' => $currentUser,
                    'flash' => ['type' => 'light', 'message' => $_POST['flashMessage']],
                    'displayType' => 'agencies',
                ]);
            } catch (UnthorizedException $e) {
                return $this->render('dashboard', [
                    'trips' => (new TripService())->findAllService($currentUser->getId()),
                    'agencies' => (new AgencyService())->findAllService(),
                    'currentUser' => $currentUser,
                    'displayType' => 'trips',
                    'caption' => "Liste des trajets",
                    'flash' => [
                        'type' => 'light',
                        'message' => 'Connexion requise'
                    ]
                ]);
            } catch (ForbiddenException $e) {
                return $this->render('dashboard', [
                    'trips' => (new TripService())->findAllService($currentUser->getId()),
                    'agencies' => (new AgencyService())->findAllService(),
                    'currentUser' => $currentUser,
                    'displayType' => 'trips',
                    'caption' => "Liste des trajets",
                    'flash' => [
                        'type' => 'light',
                        'message' => "Réservé à l'auteur du trajet ou aux administrateurs"
                    ]
                ]);
            } catch (InvalidArgumentException $e) {
                return $this->render('dashboard', [
                    'trips' => (new TripService())->findAllService($currentUser->getId()),
                    'agencies' => (new AgencyService())->findAllService(),
                    'currentUser' => $currentUser,
                    'displayType' => 'trips',
                    'caption' => "Liste des trajets",
                    'flash' => [
                        'type' => 'light',
                        'message' => 'Trajet introuvable, suppression impossible'
                    ]
                ]);
            } catch (ResourceNotFoundException $e) {
                return $this->render('dashboard', [
                    'trips' => (new TripService())->findAllService($currentUser->getId()),
                    'agencies' => (new AgencyService())->findAllService(),
                    'currentUser' => $currentUser,
                    'displayType' => 'trips',
                    'caption' => "Liste des trajets",
                    'flash' => [
                        'type' => 'light',
                        'message' => 'Trajet introuvable, suppression impossible'
                    ]
                ]);
            } catch (\RuntimeException $e) {
                return $this->render('dashboard', [
                    'trips' => (new TripService())->findAllService($currentUser->getId()),
                    'agencies' => (new AgencyService())->findAllService(),
                    'currentUser' => $currentUser,
                    'displayType' => 'trips',
                    'caption' => "Liste des trajets",
                    'flash' => [
                        'type' => 'light',
                        'message' => 'Trajet introuvable, suppression impossible'
                    ]
                ]);
            }
        }

        try {
            (new AgencyService)->createService($agency, $currentUser->getId());
            return $this->render('dashboard', [
                'agencies' => (new AgencyService())->findAllService($currentUser->getId()),
                'currentUser' => $currentUser,
                'flash' => ['type' => 'light', 'message' => $_POST['flashMessage']],
                'displayType' => 'agencies',
            ]);
        } catch (InvalidCredentialsException $e) {
            return $this->render('dashboard', [
                'trips' => (new TripService())->findAllService($currentUser->getId()),
                'agencies' => (new AgencyService())->findAllService(),
                'currentUser' => $currentUser,
                'displayType' => 'trips',
                'caption' => "Liste des trajets",
                'flash' => [
                    'type' => 'light',
                    'message' => 'Trajet introuvable, suppression impossible'
                ]
            ]);
        } catch (UnthorizedException $e) {
            return $this->render('dashboard', [
                'trips' => (new TripService())->findAllService($currentUser->getId()),
                'agencies' => (new AgencyService())->findAllService(),
                'currentUser' => $currentUser,
                'displayType' => 'trips',
                'caption' => "Liste des trajets",
                'flash' => [
                    'type' => 'light',
                    'message' => 'Connexion requise'
                ]
            ]);
        } catch (ForbiddenException $e) {
            return $this->render('dashboard', [
                'trips' => (new TripService())->findAllService($currentUser->getId()),
                'agencies' => (new AgencyService())->findAllService(),
                'currentUser' => $currentUser,
                'displayType' => 'trips',
                'caption' => "Liste des trajets",
                'flash' => [
                    'type' => 'light',
                    'message' => "Réservé à l'auteur du trajet ou aux administrateurs"
                ]
            ]);
        } catch (InvalidArgumentException $e) {
            return $this->render('dashboard', [
                'trips' => (new TripService())->findAllService($currentUser->getId()),
                'agencies' => (new AgencyService())->findAllService(),
                'currentUser' => $currentUser,
                'displayType' => 'trips',
                'caption' => "Liste des trajets",
                'flash' => [
                    'type' => 'light',
                    'message' => 'Trajet introuvable, suppression impossible'
                ]
            ]);
        } catch (ResourceNotFoundException $e) {
            return $this->render('dashboard', [
                'trips' => (new TripService())->findAllService($currentUser->getId()),
                'agencies' => (new AgencyService())->findAllService(),
                'currentUser' => $currentUser,
                'displayType' => 'trips',
                'caption' => "Liste des trajets",
                'flash' => [
                    'type' => 'light',
                    'message' => 'Trajet introuvable, suppression impossible'
                ]
            ]);
        } catch (\RuntimeException $e) {
            return $this->render('dashboard', [
                'trips' => (new TripService())->findAllService($currentUser->getId()),
                'agencies' => (new AgencyService())->findAllService(),
                'currentUser' => $currentUser,
                'displayType' => 'trips',
                'caption' => "Liste des trajets",
                'flash' => [
                    'type' => 'light',
                    'message' => 'Trajet introuvable, suppression impossible'
                ]
            ]);
        }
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
            $deletedTrip = (new TripService())->deleteService($_POST['tripId'], 5 /*$currentUser->getId()*/);

            return $this->render('dashboard', [
                'trips' => (new TripService())->findAllService($currentUser->getId()),
                'agencies' => (new AgencyService())->findAllService(),
                'currentUser' => $currentUser,
                'displayType' => 'trips',
                'caption' => "Liste des trajets",
                'flash' => [
                    'type' => 'light',
                    'message' => 'Trajet supprimé avec succès'
                ]
            ]);
        } catch (UnthorizedException $e) {
            return $this->render('dashboard', [
                'trips' => (new TripService())->findAllService($currentUser->getId()),
                'agencies' => (new AgencyService())->findAllService(),
                'currentUser' => $currentUser,
                'displayType' => 'trips',
                'caption' => "Liste des trajets",
                'flash' => [
                    'type' => 'light',
                    'message' => 'Connexion requise'
                ]
            ]);
        } catch (ForbiddenException $e) {
            return $this->render('dashboard', [
                'trips' => (new TripService())->findAllService($currentUser->getId()),
                'agencies' => (new AgencyService())->findAllService(),
                'currentUser' => $currentUser,
                'displayType' => 'trips',
                'caption' => "Liste des trajets",
                'flash' => [
                    'type' => 'light',
                    'message' => "Réservé à l'auteur du trajet ou aux administrateurs"
                ]
            ]);
        } catch (ResourceNotFoundException $e) {
            return $this->render('dashboard', [
                'trips' => (new TripService())->findAllService($currentUser->getId()),
                'agencies' => (new AgencyService())->findAllService(),
                'currentUser' => $currentUser,
                'displayType' => 'trips',
                'caption' => "Liste des trajets",
                'flash' => [
                    'type' => 'light',
                    'message' => 'Trajet introuvable, suppression impossible'
                ]
            ]);
        }
    }
}
