<?php

require_once __DIR__ . "/../config/config.php";

// start the session here so every page gets one
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


// e() = escape. Use it every time a variable is printed inside HTML.
// The ?? "" part is because some columns can be NULL.
function e($text)
{
    return htmlspecialchars((string) ($text ?? ""), ENT_QUOTES, 'UTF-8');
}


// go to another page and stop this one
function redirect($url)
{
    header("Location: " . $url);
    exit();
}


// makes a full link, like url("views/login.php")
function url($path)
{
    return BASE_URL . $path;
}


// ---------- login helpers ----------
function isLoggedIn()
{
    return isset($_SESSION['user']);
}

function currentUser()
{
    if (isLoggedIn()) {
        return $_SESSION['user'];
    }

    return null;
}

function currentUserId()
{
    if (isLoggedIn()) {
        return $_SESSION['user']['id'];
    }

    return 0;
}

function isAdmin()
{
    return isLoggedIn() && $_SESSION['user']['role'] == 'admin';
}

function isClubLeader()
{
    return isLoggedIn() && $_SESSION['user']['role'] == 'club_leader';
}


// ---------- messages ----------
// save a message, redirect, then show it on the next page
function setMessage($text, $type = "success")
{
    $_SESSION['flash_text'] = $text;
    $_SESSION['flash_type'] = $type;
}

function showMessage()
{
    if (isset($_SESSION['flash_text'])) {
        $text = $_SESSION['flash_text'];
        $type = $_SESSION['flash_type'];

        echo "<div class='alert alert-" . e($type) . "'>" . e($text) . "</div>";

        unset($_SESSION['flash_text']);
        unset($_SESSION['flash_type']);
    }
}


// ---------- file upload ----------
// $folder = profiles, items, materials or notices
// returns the new file name, or an error word
function uploadFile($file, $folder, $allowedTypes, $maxSizeMB)
{
    if (!isset($file) || $file['error'] != 0) {
        return "upload_error";
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedTypes)) {
        return "wrong_type";
    }

    if ($file['size'] > $maxSizeMB * 1024 * 1024) {
        return "too_big";
    }

    // rename it so two "photo.jpg" uploads do not overwrite each other
    $newName = time() . "_" . rand(1000, 9999) . "." . $ext;

    $target = __DIR__ . "/../uploads/" . $folder . "/" . $newName;

    if (move_uploaded_file($file['tmp_name'], $target)) {
        return $newName;
    }

    return "failed";
}


// did the upload fail?
function uploadFailed($result)
{
    return in_array($result, array("upload_error", "wrong_type", "too_big", "failed"));
}


// turn the error word into a message
function uploadErrorMessage($result)
{
    if ($result == "wrong_type") {
        return "That file type is not allowed.";
    }

    if ($result == "too_big") {
        return "The file is too large.";
    }

    return "File upload failed. Please try again.";
}


// shows a date like 07 Aug 2026
function showDate($dateString)
{
    if ($dateString == "" || $dateString == null) {
        return "&ndash;";
    }

    return date("d M Y", strtotime($dateString));
}


// shows a time like 08:10 AM
function showTime($timeString)
{
    if ($timeString == "" || $timeString == null) {
        return "&ndash;";
    }

    return date("h:i A", strtotime($timeString));
}


// turns minutes into "2 hr 15 min"
function showMinutes($minutes)
{
    if ($minutes < 1) {
        return "now";
    }

    $hours = intdiv($minutes, 60);

    $mins = $minutes % 60;

    if ($hours == 0) {
        return $mins . " min";
    }

    if ($mins == 0) {
        return $hours . " hr";
    }

    return $hours . " hr " . $mins . " min";
}


// ---------- dropdown lists ----------
// kept here so every page shows the same options
function departmentList()
{
    return array("CSE", "EEE", "BBA", "English", "Law", "Civil", "Mechanical", "Pharmacy");
}

function semesterList()
{
    return array("1st", "2nd", "3rd", "4th", "5th", "6th", "7th", "8th");
}

function complaintCategoryList()
{
    return array("Classroom", "Transport", "Library", "Canteen", "Hostel", "IT", "Other");
}

function clubTypeList()
{
    return array("Cultural", "Sports", "Technology", "Debate", "Social Work", "Science");
}


// prints the <option> tags and keeps the selected one
function printOptions($list, $selected)
{
    foreach ($list as $item) {

        $isSelected = ($item == $selected) ? " selected" : "";

        echo "<option value='" . e($item) . "'" . $isSelected . ">" . e($item) . "</option>";
    }
}


// draws one sidebar link.
// it is here and not in sidebar.php because sidebar.php is included
// twice on a page and PHP cannot declare the same function twice.
// $ready = false shows a "soon" badge instead of a link.
function menuLink($label, $path, $ready = true)
{
    $current = basename($_SERVER['PHP_SELF']);

    if (!$ready) {
        echo '<span class="sidebar-link disabled">'
           . $label
           . ' <span class="badge bg-secondary ms-1">soon</span></span>';

        return;
    }

    $isActive = (basename($path) == $current);

    echo '<a href="' . url($path) . '" class="sidebar-link' . ($isActive ? ' active' : '') . '">'
       . $label
       . '</a>';
}
