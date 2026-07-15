
<?php $__env->startSection('title', 'Danh sách sinh viên (DB)'); ?>
<?php $__env->startSection('content'); ?>
<h2>Danh sách sinh viên – Nguồn: CSDL (Eloquent)</h2>
<table>
    <thead>
        <tr>
            <th>STT</th>
            <th>Họ tên</th>
            <th>Tuổi</th>
            <th>Giới tính</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <!-- Công thức tính STT liên tục khi qua trang mới -->
            <td><?php echo e($loop->iteration + ($students->currentPage()-1)*$students->perPage()); ?></td>
            <td><?php echo e($s->name); ?></td>
            <td><?php echo e($s->age); ?></td>
            <td><?php echo e($s->gender); ?></td>
            <td><?php echo e($s->email); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>

<!-- Hiển thị nút bấm chuyển trang (Phân trang) -->
<div style="margin-top:12px">
    <?php echo e($students->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\2001230908LuongHoangThangLTMNMBuoi6\resources\views/students/index_db.blade.php ENDPATH**/ ?>