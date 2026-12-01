<?php 
	$page_name='Company/list_employee'; // permission key, independent of URL spelling
	$user = $this->session->userdata('user_id');
?>
<style>
#filter_list li {
  padding: 5px;
  cursor: pointer;
}
#filter_list li:hover {
  background: #f0f0f0;
}

 .action-dropdown {
        display: inline-block;
        margin: 0 !important;
    }

    .action-dropdown .dropdown-toggle {
        color: black !important;
        background-color: white !important;
        border: 1px solid #ccc !important;
        padding: 2px 5px !important;
        font-size: 11px !important;
        line-height: 1.2 !important;
        min-height: auto !important;
    }

    .action-dropdown .dropdown-toggle .caret {
        border-top-color: black !important;
        margin-left: 3px !important;
    }

    .action-dropdown .dropdown-menu {
        min-width: 100px !important;
        padding: 3px 0 !important;
    }

    .action-dropdown .dropdown-menu li a {
        color: black !important;
        padding: 5px 10px !important;
        font-size: 12px !important;
        display: block;
        white-space: nowrap;
    }

    .action-dropdown .dropdown-menu li a i {
        color: black !important;
        width: 16px !important;
        margin-right: 3px !important;
        text-align: center;
    }

    .action-dropdown .dropdown-menu li a:hover {
        color: black !important;
        background-color: #f5f5f5 !important;
    }

    /* Keep employee table full width */
.table.table-bordered.table-striped {
    width: 100% !important;
    table-layout: fixed;
}

/* Reduce spacing and row height */
.table.table-bordered.table-striped th,
.table.table-bordered.table-striped td {
    padding: 5px 6px !important;
    vertical-align: middle !important;
}

/* # column */
.table.table-bordered.table-striped th:nth-child(1),
.table.table-bordered.table-striped td:nth-child(1) {
    width: 5%;
}

/* Photo column */
.table.table-bordered.table-striped th:nth-child(2),
.table.table-bordered.table-striped td:nth-child(2) {
    width: 8%;
}

/* Code column */
.table.table-bordered.table-striped th:nth-child(3),
.table.table-bordered.table-striped td:nth-child(3) {
    width: 10%;
}

/* Name column */
.table.table-bordered.table-striped th:nth-child(4),
.table.table-bordered.table-striped td:nth-child(4) {
    width: 17%;
}

/* Branch column */
.table.table-bordered.table-striped th:nth-child(5),
.table.table-bordered.table-striped td:nth-child(5) {
    width: 15%;
}

/* Mobile column */
.table.table-bordered.table-striped th:nth-child(6),
.table.table-bordered.table-striped td:nth-child(6) {
    width: 15%;
}

/* Joining Date column */
.table.table-bordered.table-striped th:nth-child(7),
.table.table-bordered.table-striped td:nth-child(7) {
    width: 15%;
}

/* Status column */
.table.table-bordered.table-striped th:nth-child(8),
.table.table-bordered.table-striped td:nth-child(8) {
    width: 9%;
}

/* Action column */
.table.table-bordered.table-striped th:nth-child(9),
.table.table-bordered.table-striped td:nth-child(9) {
    width: 8%;
    white-space: nowrap;
}
</style>
<div class="x_panel">
    <div class="x_title">
        
        <div class="clearfix">
        <form action="<?= base_url()?>index.php/Company/list_employee" method="post">
            <div class="col-md-4"  >
                <input type="text" id="smart_filter" name="filter" class="form-control" placeholder="Name, code, designation or UID..." value="<?= html_escape(isset($filter) ? $filter : '') ?>" autocomplete="off" style="width: 400px;">
                <ul id="filter_list" style="border: 1px solid #ccc; list-style: none; margin: 0; padding: 5px; position: absolute; display: none; background: #fff; width: 400px; z-index: 10;">
                        <li data-key="employee_name">Employee Name</li>
                        <li data-key="employee_code">Employee Code</li>
                        <li data-key="designation">Designation</li>
                </ul>
            </div>
            <div class="col-md-3" style="float: right;" >
                <button type="submit" class="btn btn-success">Filter</button>
            </div>
        </form>
        </div>
    </div>
    <div class="x_content">
        <?php if ($this->session->flashdata('error')): ?>
          <div class="alert alert-danger">
            <?php echo $this->session->flashdata('error'); ?>
          </div>
        <?php endif; ?>
        
        <?php if ($this->session->flashdata('success')): ?>
          <div class="alert alert-success">
            <?php echo $this->session->flashdata('success'); ?>
          </div>
        <?php endif; ?>
        <table id="employee-datatable" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Photo</th>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Branch</th>
                    <!-- <th>Designation</th> -->
                    <th>Mobile</th>
                    <th>Joining Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; foreach ($employee_list as $emp): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td>
                            <?php if ($emp->employee_photo): ?>
                                <?php $photo = base_url('public/employee/' . $emp->employee_photo); ?>
                                <a href="<?= $photo ?>" target="_blank" title="Open photo">
                                    <?php if (strtolower(pathinfo($emp->employee_photo, PATHINFO_EXTENSION)) === 'pdf'): ?>
                                        <i class="fa fa-file-pdf-o"></i> View
                                    <?php else: ?>
                                        <img src="<?= $photo ?>" width="50" height="50" style="object-fit: cover;">
                                    <?php endif; ?>
                                </a>
                            <?php else: ?>
                                <span>No Photo</span>
                            <?php endif; ?>
                        </td>
                        <td><?= html_escape($emp->user_code) ?></td>
                        <td><?= $emp->employee_name ?></td>
                        <td><?= $emp->branch_name ?></td>
                        <!-- <td><?= $emp->designation_name ?></td> -->
                        <td><?= $emp->mobile ?></td>
                        <td>
                            <?= (!empty($emp->joining_date) && $emp->joining_date != '0000-00-00')
                                ? date('d-M-Y', strtotime($emp->joining_date))
                                : '' ?>
                        </td>                   
                        <td>
                            <?php if (in_array((int) $emp->employee_id, $on_leave, true)): ?>
                                <span class="label label-warning">On Leave</span>
                            <?php else: ?>
                                <span class="label label-success">Active</span>
                            <?php endif; ?>
                        </td>
                        <td class="action-column">
                            <?php if (has_access($user, $page_name, 'E')): ?>
                                <a href="<?= base_url('index.php/Company/edit_employee/' . $emp->employee_id); ?>" title="Edit">
                                    <i class="fa fa-pencil"></i>
                                </a>
                            <?php endif; ?>
                            &nbsp;
                            <?php if (has_access($user, $page_name, 'D')): ?>
                                <a href="javascript:void(0);" onclick="confirmDeleteemployee(<?= (int) $emp->employee_id ?>)" title="Delete">
                                    <i class="fa fa-trash"></i>
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>

function confirmDeleteemployee(tid) {
     if (event) event.preventDefault();
    if (confirm("Are you sure you want to delete this employee?")) {
        $.ajax({
            url: "<?= base_url('index.php/Company/delete_employee') ?>",
            type: "POST",
            data: { id: tid },
            dataType: "json",
            success: function(response) {
             console.log(response); 
                if (response.status == 1) {
                    alert(response.message);
                    location.reload(); // Reload only on successful deletion
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.log(error);
                alert("An unexpected error occurred.");
            }
        });
    }
}


const input = document.getElementById('smart_filter');
const list = document.getElementById('filter_list');

input.addEventListener('focus', () => {
  list.style.display = 'block';
});

document.addEventListener('click', function(e) {
  if (!input.contains(e.target) && !list.contains(e.target)) {
    list.style.display = 'none';
  }
});

Array.from(list.children).forEach(item => {
  item.addEventListener('click', () => {
    input.value = item.innerText + ': ';
    input.focus();
    list.style.display = 'none';
  });
});

$(document).ready(function () {

    $('#employee-datatable').DataTable({
        searching: false,       
        lengthChange: true,     
        pageLength: 10,        
        ordering: true,         
        info: true,             
        paging: true,          

        columnDefs: [
            {
                orderable: false,
                targets: [1, 8]  
            }
        ]
    });

});
</script>