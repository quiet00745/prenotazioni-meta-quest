<?php

namespace App\Services;

use Exception;

/**
 * Errore "prenotazione non permessa": il messaggio è già in italiano
 * e viene mostrato così com'è all'utente.
 */
class BookingNotAllowed extends Exception {}
