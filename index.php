<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'common/auth.php';
include_once('common/db.php');

function sendLowStockEmail($parts){

    $to = "abhishekbharthi@evoto.co.uk";
    $subject = "Low Stock Alert";
  
    $message = "Following parts are low:\n\n";
  
    foreach($parts as $p){
      $message .= $p['part_name']." - Qty: ".$p['qty']."\n";
    }
  
    mail($to, $subject, $message) or die('Email not working');
  }

 
// SAVE
if(isset($_POST['save'])){

   // print_r($_POST);
    $get_make_sql = $pdo->prepare("SELECT * FROM car_makes WHERE id=?");
    $get_make_sql->execute([$_POST['make_id']]);
    $carmake = $get_make_sql->fetch(PDO::FETCH_ASSOC);

    $get_model_sql = $pdo->prepare("SELECT * FROM car_models WHERE id=?");
    $get_model_sql->execute([$_POST['model_id']]);
    $carmodel = $get_model_sql->fetch(PDO::FETCH_ASSOC);

    $get_part_sql = $pdo->prepare("SELECT * FROM parts_master WHERE id=?");
    $get_part_sql->execute([$_POST['part_id']]);
    $car_part = $get_part_sql->fetch(PDO::FETCH_ASSOC);

    $editmodels = [];

    if(isset($edit['make_id'])){
        $stmt = $pdo->prepare("SELECT * FROM car_models WHERE make_id=?");
        $stmt->execute([$edit['make_id']]);
        $editmodels = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    $id = $_POST['id'] ?? null;

    if(!empty($id)){

        // Get current qty from DB (safe)
        $stmt = $pdo->prepare("SELECT qty, part_name FROM parts WHERE id=?");
        $stmt->execute([$id]);
        $part = $stmt->fetch(PDO::FETCH_ASSOC);

        $oldQty = $part['qty'];
        $newQty = $_POST['qty'];

        // If qty changed → require note
        if($oldQty != $newQty){

            if(empty($_POST['note'])){
                header("Location: index.php?msg=note_required&id=".$id);
                exit;
            }

            session_start();

            // Insert transaction (ADJUST)
            $pdo->prepare("
            INSERT INTO transactions 
            (part_id, part_name, qty, note, action_type, old_qty, new_qty, created_at, user)
            VALUES (?,?,?,?, 'ADJUST', ?, ?, NOW(), ?)
            ")->execute([
                $id,
                $car_part['name'],
                ($newQty - $oldQty),
                $_POST['note'],
                $oldQty,
                $newQty,
                $_SESSION['fullname']
            ]);


            $parts = $pdo->query("SELECT * FROM parts WHERE qty <= threshold AND alert_sent=0")->fetchAll(PDO::FETCH_ASSOC);

            if(count($parts) > 0){

                sendLowStockEmail($parts);

                foreach($parts as $p){
                    $pdo->prepare("UPDATE parts SET alert_sent=1 WHERE id=?")
                        ->execute([$p['id']]);
                }
            }



        }

    // echo '<pre>';
    // print_r($_POST);
    // print_r($carmake['name'].'---'.
    // $carmodel['name'].'---'.
    // $car_part['name']);
    // exit;

        // Update part
        $stmt = $pdo->prepare("
        UPDATE parts 
        SET car_make=?, car_model=?, part_name=?, qty=?, threshold=?, cost=?, make_id=?, model_id=?, part_id=?
        WHERE id=?
        ");

        $stmt->execute([
            $carmake['name'],
            $carmodel['name'],
            $car_part['name'],
            $newQty,
            $_POST['threshold'],
            $_POST['cost'],
            $_POST['make_id'],
            $_POST['model_id'],
            $_POST['part_id'],
            $id
        ]);

    } else {

        // INSERT NEW PART
        $stmt = $pdo->prepare("
        INSERT INTO parts (car_make,car_model,part_name,qty,threshold,cost,make_id,model_id,part_id)
        VALUES (?,?,?,?,?,?,?,?,?)
        ");

        $stmt->execute([
            $carmake['name'],
            $carmodel['name'],
            $car_part['name'],
            $_POST['qty'],
            $_POST['threshold'],
            $_POST['cost'],
            $_POST['make_id'],
            $_POST['model_id'],
            $_POST['part_id']
        ]);
    }

    header("Location: index.php?msg=success");
    exit;
}

// DELETE
if(isset($_GET['delete'])){
    $pdo->prepare("UPDATE parts SET is_deleted=1 WHERE id=?")->execute([$_GET['delete']]);
    header("Location: index.php?msg=delete"); exit;
}

// FETCH
$parts = $pdo->query("SELECT p.*, m.name as make, mo.name as model, pm.name as part
FROM parts p
Left JOIN car_makes m ON  m.id = p.make_id
Left JOIN car_models mo ON  mo.id = p.model_id
Left JOIN parts_master pm ON pm.id = p.part_id WHERE p.is_deleted=0")->fetchAll(PDO::FETCH_ASSOC);

$edit = null;

if(isset($_GET['edit'])){
    $stmt = $pdo->prepare("SELECT * FROM parts WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);

    $models = [];

    if(isset($edit['make_id'])){
        $stmt = $pdo->prepare("SELECT * FROM car_models WHERE make_id=?");
        $stmt->execute([$edit['make_id']]);
        $editmodels = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}

?>

<?php include_once('common/head.php'); ?>

<body>
<div class="menu-toggle" onclick="toggleMenu()">☰</div>
<?php include_once('common/sidebar.php'); ?>

<div class="main">

    <div class="card">
        <h3><?= $edit ? 'Edit Part' : 'Add Part' ?></h3>
        <form method="POST" style="display:flex;gap:10px;flex-wrap:wrap">
            <div class="form-row">

                <div class="form-field">
                    <label>Make</label>
                  
                        <select name="make_id" id="make">
                            <option value="">Select Make</option>
                            <?php
                            $makes = $pdo->query("SELECT * FROM car_makes")->fetchAll();
                            foreach($makes as $m){ ?>
                                <option value="<?php echo $m['id']; ?>"
                                <?php if($edit['make_id'] == $m['id']) { echo 'selected'; }else{ echo ''; } ?>>
                                <?php echo $m['name'] ?>
                              </option>
                         <?php   }   ?>
                        </select>
                    
                </div>

                <div class="form-field">
                    <label>Model</label>
                    
                    <select name="model_id" id="model">
                        <option value="">Select Model</option>

                        <?php foreach($editmodels as $m): ?>
                            <option value="<?= $m['id'] ?>"
                            <?= ($edit && $edit['model_id'] == $m['id']) ? 'selected' : '' ?>>
                            <?= $m['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    
                </div>

                <div class="form-field">
                    <label>Part</label>
                  
                        <select name="part_id">
                            <option value="">Select Part</option>
                            <?php
                            $parts_master = $pdo->query("SELECT * FROM parts_master")->fetchAll();
                            foreach($parts_master as $p){ ?>
                                <option value="<?= $p['id'] ?>"
                                <?= ($edit['part_id'] == $p['id']) ? 'selected' : '' ?>>
                                <?= $p['name'] ?>
                              </option>
                           <?php }
                            ?>
                        </select>
                   
                </div>

                <div class="form-field">
                    <label>Qty</label>
                    <input type="number" name="qty" value="<?= $edit['qty'] ?? '' ?>">
                </div>

                <div class="form-field">
                    <label>Threshold</label>
                    <input type="number" name="threshold" value="<?= $edit['threshold'] ?? '' ?>">
                </div>

                <div class="form-field">
                    <label>Cost(£)</label>
                    <input type="number" name="cost" value="<?= $edit['cost'] ?? '' ?>">
                </div>

                <div class="form-field">
                    <label>Adjustment Note</label>
                    <input type="text" name="note" placeholder="Required if qty changed">
                </div>

                <div class="form-field button-field">
                    <label>&nbsp;</label>
                    <button class="save" name="save">Save</button>
                </div>

            </div>
            <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
            <input type="hidden" name="old_qty" value="<?= $edit['qty'] ?? '' ?>">
        </form>

        <?php if(isset($_GET['msg'])): ?>
            <div style="padding: 14px 14px 14px 0px">
                <?php 
                if($_GET['msg']=='success') echo "Data saved successfully!";
                if($_GET['msg']=='deleted') echo "Data deleted successfully!";
                if($_GET['msg']=='note_required') echo "When you are make change in quantity Adjustment note is required.";
                ?>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="card">
        <h3>Inventory List</h3>
      	<div class="table-responsive">
        <table id="table" class="display ">
            <thead>
                <tr>
                    <th>Make</th>
                    <th>Model</th>
                    <th>Part</th>
                    <th>Qty</th>
                    <th>Threshold</th>
                    <th>Cost(£)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            foreach($parts as $p):
           // print_r($parts);
            ?>
                <tr class="<?= ($p['qty'] <= $p['threshold']) ? 'low-stock':'' ?>">
                    <td><?= $p['car_make'] ?></td>
                    <td><?= $p['car_model'] ?></td>
                    <td><?= $p['part_name'] ?></td>
                    <td><?= $p['qty'] ?></td>
                    <td><?= $p['threshold'] ?></td>
                    <td><?= $p['cost'] ?></td>
                    <td>
                    <a href="?edit=<?= $p['id'] ?>"><button class="edit">Edit</button></a>
                    <a href="?delete=<?= $p['id'] ?>"><button class="delete">Delete</button></a>
                    <button onclick="usePart(<?= $p['id'] ?>,'<?= $p['part_name'] ?>')">Use</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
      </div>
    </div>
        
</div>
        
        <script>
        $(document).ready(function(){
            $('#table').DataTable();
        });
        </script>
        <script>
        function usePart(id,name){
            document.getElementById('useModal').style.display='block';
            document.getElementById('part_id').value=id;
        }
        
        function closeModal(){
            document.getElementById('useModal').style.display='none';
        }
        
        function submitUse(){
            fetch('use_part.php',{
                method:'POST',
                headers:{'Content-Type':'application/json'},
                body:JSON.stringify({
                    id:document.getElementById('part_id').value,
                    qty:document.getElementById('use_qty').value,
                    note:document.getElementById('use_note').value,
                    date:document.getElementById('use_date').value
                })
            }).then(()=>location.reload());
        }

        function usePart(id,name){
            document.getElementById('useModal').style.display='block';
            document.getElementById('modalOverlay').style.display='block';
            document.getElementById('part_id').value=id;
        }
        function closeModal(){
            document.getElementById('useModal').style.display='none';
            document.getElementById('modalOverlay').style.display='none';
        }

        const overlay = document.getElementById('modalOverlay');

        if(overlay){
            overlay.addEventListener('click', closeModal);
        }


        const qtyInput = document.querySelector('[name="qty"]');
        const noteField = document.querySelector('[name="note"]');
        const oldQty = document.querySelector('[name="old_qty"]').value;

        qtyInput.addEventListener('input', ()=>{
           
        if(oldQty.trim() !== '' && qtyInput.value != oldQty){
            noteField.required = true;
            noteField.style.border = "1px solid red";
        } else {
            noteField.required = false;
            noteField.style.border = "";
        }
        });

        document.addEventListener('DOMContentLoaded', function(){

            const make = document.getElementById('make');
            const model = document.getElementById('model');
            const selectedModel = "<?= $edit['model_id'] ?? '' ?>";

            // Load models when make changes
            make.addEventListener('change', function(){

                if(!this.value){
                    model.innerHTML = '<option>Select Model</option>';
                    return;
                }

                fetch('get_models.php?make_id='+this.value)
                .then(res=>res.json())
                .then(data=>{
                    model.innerHTML = '<option>Select Model</option>';

                    data.forEach(m=>{
                    model.innerHTML += `<option value="${m.id}">${m.name}</option>`;
                    });
                });

            });

            // 🔥 ONLY for EDIT mode
            if(make.value && selectedModel){

                fetch('get_models.php?make_id='+make.value)
                .then(res=>res.json())
                .then(data=>{
                    model.innerHTML = '<option>Select Model</option>';

                    data.forEach(m=>{
                    let selected = (m.id == selectedModel) ? 'selected' : '';
                    model.innerHTML += `<option value="${m.id}" ${selected}>${m.name}</option>`;
                    });
                });

            }

        });

       
        </script>
        
        <div id="useModal" >
        <h3>Allocate Part</h3>
        
        <input type="hidden" id="part_id">
        
        <label>Quantity</label><br>
        <input type="number" id="use_qty"><br><br>
        
        <label>Note (Car / Job)</label><br>
        <input type="text" id="use_note" oninput="this.value = this.value.toUpperCase();"><br><br>
        
        <label>Date</label><br>
        <input type="date" id="use_date"><br><br>
        
        <button onclick="submitUse()">Submit</button>
        <button onclick="closeModal()">Cancel</button>
        </div>
        
        <div id="modalOverlay" class="modal-overlay"></div>
        </body>
        </html>