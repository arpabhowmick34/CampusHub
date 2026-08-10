<?php

require_once "../includes/auth_check.php";
require_once "../classes/Club.php";

$club = new Club();

// find the club from the logged in user, not from the URL
$row = $club->getClubByLeader(currentUserId());

if (!$row) {
    setMessage("You are not the leader of any club.", "danger");
    redirect(url("views/clubs.php"));
}

$club_id = $row['id'];

$message = "";


// approve a member
if (isset($_GET['approve'])) {

    $member_id = (int) $_GET['approve'];

    $member = $club->getMemberById($member_id);

    // member must belong to this club
    if ($member && $member['club_id'] == $club_id) {

        $club->approveMember($member_id);

        setMessage("Member approved.", "success");

    } else {
        setMessage("That member is not in your club.", "danger");
    }

    redirect(url("views/club_manage.php"));
}


// remove a member
if (isset($_GET['remove'])) {

    $member_id = (int) $_GET['remove'];

    $member = $club->getMemberById($member_id);

    if ($member && $member['club_id'] == $club_id) {

        $club->removeMember($member_id);

        setMessage("Member removed.", "success");

    } else {
        setMessage("That member is not in your club.", "danger");
    }

    redirect(url("views/club_manage.php"));
}


// post an announcement
if (isset($_POST['announce'])) {

    $title = trim($_POST['title']);
    $text  = trim($_POST['message']);

    if ($club->addAnnouncement($club_id, $title, $text)) {

        setMessage("Announcement posted.", "success");

        redirect(url("views/club_manage.php"));
    }

    $message = "Could not post the announcement.";
}


// delete an announcement
if (isset($_GET['delete_announcement'])) {

    $aid = (int) $_GET['delete_announcement'];

    $a = $club->getAnnouncementById($aid);

    if ($a && $a['club_id'] == $club_id) {

        $club->deleteAnnouncement($aid);

        setMessage("Announcement deleted.", "success");

    } else {
        setMessage("That announcement is not in your club.", "danger");
    }

    redirect(url("views/club_manage.php"));
}


$pending  = $club->getMembers($club_id, "pending");
$approved = $club->getMembers($club_id, "approved");

$pageTitle = "Manage Club";

include("../includes/page_start.php");

?>

<h1 class="mb-1">Manage: <?php echo e($row['name']); ?></h1>

<p class="text-muted mb-4">You are the leader of this club.</p>

<?php showMessage(); ?>

<?php if ($message != "") { ?>
    <div class="alert alert-danger"><?php echo e($message); ?></div>
<?php } ?>

<div class="row g-4">

    <div class="col-md-6">

        <div class="card shadow-sm mb-4">

            <div class="card-header bg-white">
                <strong>Join Requests</strong>
                <span class="badge bg-warning text-dark"><?php echo e($pending->num_rows); ?></span>
            </div>

            <div class="card-body">

                <?php if ($pending->num_rows == 0) { ?>
                    <p class="text-muted mb-0">No pending requests.</p>
                <?php } ?>

                <?php while ($m = $pending->fetch_assoc()) { ?>

                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">

                        <div>
                            <?php echo e($m['name']); ?>
                            <br><small class="text-muted">
                                <?php echo e($m['student_id']); ?> &bull; <?php echo e($m['department']); ?>
                            </small>
                        </div>

                        <div>
                            <a href="?approve=<?php echo e($m['id']); ?>"
                               class="btn btn-sm btn-success">Approve</a>

                            <a href="?remove=<?php echo e($m['id']); ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Reject this request?');">Reject</a>
                        </div>

                    </div>

                <?php } ?>

            </div>

        </div>

        <div class="card shadow-sm">

            <div class="card-header bg-white">
                <strong>Members</strong>
                <span class="badge bg-success"><?php echo e($approved->num_rows); ?></span>
            </div>

            <div class="card-body">

                <?php if ($approved->num_rows == 0) { ?>
                    <p class="text-muted mb-0">No members yet.</p>
                <?php } ?>

                <?php while ($m = $approved->fetch_assoc()) { ?>

                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">

                        <div>
                            <?php echo e($m['name']); ?>
                            <br><small class="text-muted">
                                <?php echo e($m['student_id']); ?> &bull; <?php echo e($m['department']); ?>
                            </small>
                        </div>

                        <a href="?remove=<?php echo e($m['id']); ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Remove this member?');">Remove</a>

                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

    <div class="col-md-6">

        <div class="card shadow-sm mb-4">

            <div class="card-header bg-white"><strong>Post an Announcement</strong></div>

            <div class="card-body">

                <form method="POST">

                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Message</label>
                        <textarea name="message" class="form-control" rows="4" required></textarea>
                    </div>

                    <button type="submit" name="announce" class="btn btn-primary w-100">Post</button>

                </form>

            </div>

        </div>

        <div class="card shadow-sm">

            <div class="card-header bg-white"><strong>Past Announcements</strong></div>

            <div class="card-body">

                <?php $announcements = $club->getAnnouncements($club_id); ?>

                <?php if ($announcements->num_rows == 0) { ?>
                    <p class="text-muted mb-0">Nothing posted yet.</p>
                <?php } ?>

                <?php while ($a = $announcements->fetch_assoc()) { ?>

                    <div class="border-bottom pb-2 mb-2">

                        <div class="d-flex justify-content-between">
                            <strong><?php echo e($a['title']); ?></strong>
                            <a href="?delete_announcement=<?php echo e($a['id']); ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Delete this announcement?');">Delete</a>
                        </div>

                        <p class="mb-1"><?php echo nl2br(e($a['message'])); ?></p>

                        <small class="text-muted"><?php echo showDate($a['created_at']); ?></small>

                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/page_end.php"); ?>
