<?php
// require_once __DIR__ . '/../serverconfig/checkuserloginsession.php';
require_once __DIR__ . '/../serverconfig/db.php';
require_once __DIR__ . '/../serverconfig/dbconnect.php';

$prize_list="SELECT * FROM prizes";
$result_prize = mysqli_query($db, $prize_list);
if (!$result_prize) {
    die("Query failed: " . mysqli_error($db));
}

$prizes = [];
while ($row = mysqli_fetch_assoc($result_prize)) {
    $prizes[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Event Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .card {
            border-radius: 1rem;
        }
        h1 {
            font-size: 2rem;
            font-weight: bold;
        }
        .badge {
            font-size: 0.85rem;
            padding: 0.5em 0.7em;
        }
    </style>
</head>
<body>
<div class="container-fluid py-4">
    <!-- Event Title -->
    <div class="text-center mb-4">
        <h1 class="fw-bold text-primary">🎉 Paddy Event</h1>
        <p class="text-muted">winners, and availability all in one place.</p>
    </div>
     <div class="d-flex align-items-right mb-3">
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h1 class="mb-0">🎉 Event Dashboard</h1>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>Prize ID</th>
                                    <th>Prize Name</th>
                                    <th>Max Prizes</th>
                                    <th>Completed Prizes</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($prizes as $prize): 
                                    $prize_id=htmlspecialchars($prize['id']);
                                    $prize_name=htmlspecialchars($prize['prize_name']);
                                    $max_prizes = htmlspecialchars($prize['Number_of_prizes']);
                                    $status = htmlspecialchars($prize['status']);

                                    $prize['items_available_prices']=0;
                                    $prize['items_allocatted_price']=0;
                                    $prize['winnerDetails']=[];
                                    
                                    if($prize['prize_type']==='megaprize'){
                                        $prize_id=$prize['id'];
                                        $sql="SELECT no_available_price,no_allocatted_price FROM `items` where id= $prize_id";
                                        $itemstableresults=$conn->query($sql);
                                        if($itemstableresults && $itemstableresults->num_rows>0){
                                            $itemrow=$itemstableresults->fetch_assoc();
                                            $prize['items_available_prices']=$itemrow['no_available_price'];
                                            $prize['items_allocatted_price']=$itemrow['no_allocatted_price'];
                                            if($prize['items_available_prices']!==$prize['Number_of_prizes']){
                                                $prize['error']="Mismatch Between prizes and Items Data";
                                            }
                                            if(intval($prize['items_allocatted_price'])>=intval($prize['items_available_prices'])){
                                                $prize['error']="All the Prizes are allocatted";
                                            }
                                            $sql="SELECT * FROM allocated_prize where PRIZE=$prize_id";
                                            $winnerdetails_result = $conn->query($sql);
                                            if ($winnerdetails_result && $winnerdetails_result->num_rows > 0) {
                                                while($winner = $winnerdetails_result->fetch_assoc()) {
                                                   $prize['winnerDetails'][]=[$winner['user_name'],$winner['USER_id'],$winner['DATE']];
                                                } 
                                            }
                                        }
                                    }

                                    if($prize['prize_type']==='megafour'){
                                        $prize_id=$prize['id'];
                                        $sql="SELECT COUNT(*) AS total_spins FROM winners_newvertical where prize_id = '$prize_id'";
                                        $spinresult = $db->query($sql);
                                        if ($spinresult && $spinrow = $spinresult->fetch_assoc()) {
                                            $prize['items_allocatted_price'] = intval($spinrow['total_spins']);
                                            if($prize['items_allocatted_price'] >= intval($prize['Number_of_prizes'])) {
                                                $prize['error'] = "All the Prizes are allocatted";
                                            }  
                                            $sql="SELECT * FROM winners_newvertical WHERE prize_id='$prize_id'";
                                            $winnerdetails_result = $db->query($sql);
                                            if ($winnerdetails_result && $winnerdetails_result->num_rows>0){
                                                while($winner = $winnerdetails_result->fetch_assoc()) {
                                                    $prize['winnerDetails'][] = [$winner['name'], $winner['participant_id'],$winner['draw_date']];
                                                }
                                            }
                                        }
                                    }

                                    if($prize['prize_type']==='normalprize'){
                                        $prize_id=$prize['id'];
                                        $sql="SELECT COUNT(*) AS total_normal FROM winners where prize_id = '$prize_id'";
                                        $normalresult = $db->query($sql);
                                        if ($normalresult && $normalrow = $normalresult->fetch_assoc()) {
                                            $prize['items_allocatted_price'] = intval($normalrow['total_normal']);
                                            if($prize['items_allocatted_price'] >= intval($prize['Number_of_prizes'])) {
                                                $prize['error'] = "All the Prizes are allocatted";
                                            }
                                            $sql="SELECT winners.win_date,ps.tobe_display FROM winners 
                                            LEFT JOIN participants as ps on ps.id=winners.participant_id
                                            WHERE prize_id='$prize_id'";
                                            $winnerdetails_result = $db->query($sql);
                                            if ($winnerdetails_result && $winnerdetails_result->num_rows>0){
                                                while($winner = $winnerdetails_result->fetch_assoc()) {
                                                    $prize['winnerDetails'][] = [$winner['tobe_display'], $winner['tobe_display'],$winner['win_date']];
                                                }
                                            }
                                        }
                                    }

                                    $winnerDetailsJson = htmlspecialchars(json_encode($prize['winnerDetails']), ENT_QUOTES, 'UTF-8');
                                ?>
                                    <tr>
                                        <td><?= $prize_id ?></td>
                                        <td class="fw-bold"><?= $prize_name; ?></td>
                                        <td><?= $max_prizes; ?></td>
                                        <td class="text-success fw-semibold"><?= $prize['items_allocatted_price']; ?></td>
                                        <td>
                                            <?php if (!empty($prize['error'])): ?>
                                                <span class="badge bg-danger"><?= $prize['error'] ?></span>
                                            <?php else: ?>
                                                <span class="badge <?= $status === 'active' ? 'bg-success' : 'bg-secondary' ?>">
                                                    <?= ucfirst($status); ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if(!empty($winnerDetailsJson) && strtoupper($winnerDetailsJson) !== 'NULL'):?>
                                                <button 
                                                    class="btn btn-primary btn-sm"
                                                    data-id="<?= (int) $prize_id ?>"
                                                    data-winnerdetails="<?= $winnerDetailsJson ?>"
                                                    onclick="openWinnerModal(this)">
                                                    View Winner
                                                </button>
                                            <?php else: ?>
                                                <span class="text-muted">No Winners</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Winner Modal -->
<div class="modal fade" id="winnerModal" tabindex="-1" aria-labelledby="winnerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-3 shadow">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="winnerModalLabel">🏆 Winner Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="max-height: 300px; overflow:auto;">
        <table class="table table-bordered table-sm">
          <thead class="table-light">
            <tr>
              <th>Winner</th>
              <th>Time</th>
            </tr>
          </thead>
          <tbody id="winnerTableBody">
            <!-- Filled dynamically -->
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let currentPrizeId = null;

    function openWinnerModal(button) {
        currentPrizeId = button.dataset.id;
        let winners = [];
        try {
            winners = JSON.parse(button.dataset.winnerdetails);
        } catch (e) {
            console.error("Invalid JSON in winnerDetails", e);
        }

        const tbody = document.getElementById('winnerTableBody');
        tbody.innerHTML = '';
        if (Array.isArray(winners) && winners.length > 0) {
            winners.forEach(function(row) {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${row[0]}</td>
                    <td>${row[2]}</td>
                `;
                tbody.appendChild(tr);
            });
        } else {
            tbody.innerHTML = '<tr><td colspan="2" class="text-center text-muted">No winners found</td></tr>';
        }

        const modal = new bootstrap.Modal(document.getElementById('winnerModal'));
        modal.show();
    }

    document.getElementById('makeAvailableBtn').addEventListener('click', function () {
        if (currentPrizeId) {
            resetStatus(currentPrizeId);
        }
    });
</script>

</body>
</html>
