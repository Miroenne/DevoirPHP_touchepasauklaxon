<?php

namespace App\Controllers;

use App\Controllers\Controller;
use App\Exceptions\{
    ForbiddenException,
    ResourceNotFoundException,
    UnthorizedException,
    InvalidArgumentException,
    ExceptionSerialize
};
use JsonSerializable;
use App\Models\Trip;
use App\Services\{TripService};
use DateTimeImmutable;
use RuntimeException;

class TripController extends Controller
{


    protected ExceptionSerialize $serialize;
    protected TripService $tripService;


    public function __construct()
    {
        parent::__construct();
        $this->tripService = new TripService;
    }

    public function getService(): object
    {
        return new TripService;
    }

    public function createController(): string
    {

        $departureDate = $_POST['departureDate'];
        $departureTime = $_POST['departureTime'];
        $arrivalDate = $_POST['arrivalDate'];
        $arrivalTime = $_POST['arrivalTime'];

        $departureAt = new DateTimeImmutable($departureDate . $departureTime);
        $arrivalAt = new DateTimeImmutable($arrivalDate . $arrivalTime);

        $availablePlaces = $_POST['availablePlaces'];
        $totalPlaces = $_POST['totalPlaces'];
        $authorId = $_SESSION['userId'] ?? null;
        $fromAgencyId = $_POST['fromAgency'];
        $toAgencyId = $_POST['toAgency'];

        $trip = new Trip(
            $departureAt,
            $arrivalAt,
            $availablePlaces,
            $totalPlaces,
            $authorId,
            $fromAgencyId,
            $toAgencyId
        );

        try {
            $this->tripService->createService($trip, $authorId);
        } catch (InvalidArgumentException $e) {
            $error = $this->serialize->serializeException(
                $e->getMessage(),
                $e->getStatusCode()
            );
            return $this->toJson($error);
        } catch (ResourceNotFoundException $e) {
            $error = $this->serialize->serializeException(
                $e->getMessage(),
                $e->getCode()
            );

            return $this->toJson($error);
        } catch (RuntimeException $e) {
            $error = $this->serialize->serializeException(
                $e->getMessage(),
                $e->getCode()
            );
            return $this->toJson($error);
        }
        $result = [
            'message' => 'Trajet créé avec succès',
            'responseCode' => 200
        ];

        return $this->toJson($result);
    }

    public function updateController(): string
    {
        $tripId = $_POST['tripId'];
        $departureDate = $_POST['departureDate'];
        $departureTime = $_POST['departureTime'];
        $arrivalDate = $_POST['arrivalDate'];
        $arrivalTime = $_POST['arrivalTime'];

        $departureAt = new DateTimeImmutable($departureDate . $departureTime);
        $arrivalAt = new DateTimeImmutable($arrivalDate . $arrivalTime);

        $availablePlaces = $_POST['availablePlaces'];
        $totalPlaces = $_POST['totalPlaces'];
        $authorId = $_SESSION['userId'] ?? null;
        $fromAgencyId = $_POST['fromAgency'];
        $toAgencyId = $_POST['toAgency'];

        $trip = new Trip(
            id: $tripId,
            departureAt: $departureAt,
            arrivalAt: $arrivalAt,
            availablePlaces: $availablePlaces,
            totalPlaces: $totalPlaces,
            authorId: $authorId,
            fromAgencyId: $fromAgencyId,
            toAgencyId: $toAgencyId
        );

        try {
            $this->tripService->updateService($trip, $authorId);
        } catch (InvalidArgumentException $e) {
            $error = $this->serialize->serializeException(
                $e->getMessage(),
                $e->getStatusCode()
            );
            return $this->toJson($error);
        } catch (ResourceNotFoundException $e) {
            $error = $this->serialize->serializeException(
                $e->getMessage(),
                $e->getCode()
            );

            return $this->toJson($error);
        } catch (RuntimeException $e) {
            $error = $this->serialize->serializeException(
                $e->getMessage(),
                $e->getCode()
            );
            return $this->toJson($error);
        }
        $result = [
            'message' => 'Trajet mis à jour avec succès',
            'responseCode' => 200
        ];

        return $this->toJson($result);
    }

    public function findAvailablesTripsController(): string
    {

        try {
            $availableTrips = $this->tripService->findAvailablesTripsService();

            $result = ['availablesTrip' => $availableTrips, 'responseCode' => 200];
            return $this->toJson($result);
        } catch (ResourceNotFoundException $e) {
            $error = $this->serialize->serializeException($e->getMessage(), $e->getStatusCode());
            return $this->toJson($error);
        }
    }
}
