<?php
// config/session.php
function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function isSessionActive() {
    return session_status() === PHP_SESSION_ACTIVE;
}

function destroySession() {
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}