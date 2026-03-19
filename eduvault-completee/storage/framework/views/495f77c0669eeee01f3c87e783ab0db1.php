<?php $__env->startSection('title', $student->full_name); ?>
<?php $__env->startSection('page-title', $student->full_name); ?>

<?php $__env->startSection('topbar-actions'); ?>
<a href="<?php echo e(route('students.edit', $student)); ?>" class="btn btn-outline btn-sm">
  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
  Edit
</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
  $avg = $student->average_grade;
  $att = $student->attendance_percentage;
  $gl  = $student->grade_label;
?>

<nav class="breadcrumb" aria-label="Breadcrumb">
  <a href="<?php echo e(route('students.index')); ?>">Students</a>
  <span>›</span>
  <span aria-current="page"><?php echo e(e($student->full_name)); ?></span>
</nav>

<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start">

  
  <div>
    
    <div class="card" style="margin-bottom:20px">
      <div class="profile-header">
        <?php if (isset($component)) { $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.avatar','data' => ['initials' => $student->initials,'id' => $student->id,'size' => 'lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['initials' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($student->initials),'id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($student->id),'size' => 'lg']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b)): ?>
<?php $attributes = $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b; ?>
<?php unset($__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b)): ?>
<?php $component = $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b; ?>
<?php unset($__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b); ?>
<?php endif; ?>
        <div>
          <div class="profile-name"><?php echo e(e($student->full_name)); ?></div>
          <div class="profile-meta">
            <?php echo e(e($student->roll_number)); ?> · Class <?php echo e($student->class); ?> · <?php echo e($student->gender); ?>

          </div>
          <div class="profile-tags" style="margin-top:10px">
            <?php if($student->status === 'Active'): ?>
              <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['color' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => 'green']); ?>Active <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
            <?php elseif($student->status === 'On Leave'): ?>
              <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['color' => 'amber']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => 'amber']); ?>On Leave <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
            <?php else: ?>
              <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['color' => 'gray']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => 'gray']); ?>Inactive <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
            <?php endif; ?>
            <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['color' => 'blue']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => 'blue']); ?><?php echo e($student->class); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['color' => 'gray']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => 'gray']); ?><?php echo e($student->gender); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
          </div>
        </div>
      </div>

      
      <div class="info-grid" role="list">
        <div class="info-cell" role="listitem">
          <div class="info-label">Email</div>
          <div class="info-value">
            <?php if($student->email): ?>
              <a href="mailto:<?php echo e($student->email); ?>" style="color:var(--primary)"><?php echo e(e($student->email)); ?></a>
            <?php else: ?> — <?php endif; ?>
          </div>
        </div>
        <div class="info-cell" role="listitem">
          <div class="info-label">Contact</div>
          <div class="info-value">
            <?php if($student->contact): ?>
              <a href="tel:<?php echo e($student->contact); ?>" style="color:var(--primary)"><?php echo e(e($student->contact)); ?></a>
            <?php else: ?> — <?php endif; ?>
          </div>
        </div>
        <div class="info-cell" role="listitem">
          <div class="info-label">Parent / Guardian</div>
          <div class="info-value"><?php echo e(e($student->parent_name) ?: '—'); ?></div>
        </div>
        <div class="info-cell" role="listitem">
          <div class="info-label">Date of Birth</div>
          <div class="info-value">
            <?php echo e($student->dob ? $student->dob->format('d M Y') . ' (' . $student->dob->age . ' yrs)' : '—'); ?>

          </div>
        </div>
        <div class="info-cell" style="grid-column:1/-1" role="listitem">
          <div class="info-label">Address</div>
          <div class="info-value"><?php echo e(e($student->address) ?: '—'); ?></div>
        </div>
      </div>

      
      <div class="perf-grid">
        <div class="perf-box">
          <div class="perf-value" style="color:var(--primary)"><?php echo e($avg); ?>%</div>
          <div class="perf-label">Avg Grade</div>
        </div>
        <div class="perf-box">
          <div class="perf-value" style="color:<?php echo e($att >= 75 ? 'var(--success)' : 'var(--danger)'); ?>"><?php echo e($att); ?>%</div>
          <div class="perf-label">Attendance</div>
        </div>
        <div class="perf-box">
          <div class="perf-value" style="color:var(--warning)"><?php echo e($gl); ?></div>
          <div class="perf-label">Overall Grade</div>
        </div>
      </div>
    </div>

    
    <div class="card">
      <div class="card-header">
        <div class="card-title">Academic Performance</div>
        <a href="<?php echo e(route('grades.index')); ?>" class="btn btn-ghost btn-sm">View All Grades →</a>
      </div>
      <?php $__empty_1 = true; $__currentLoopData = $student->grades->sortBy('subject'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="subject-row">
          <div class="subject-name"><?php echo e($grade->subject); ?></div>
          <div class="subject-bar">
            <?php if (isset($component)) { $__componentOriginalc1838dab69175fa625a76ca35492c358 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc1838dab69175fa625a76ca35492c358 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.progress-bar','data' => ['value' => $grade->score,'label' => false]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('progress-bar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($grade->score),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc1838dab69175fa625a76ca35492c358)): ?>
<?php $attributes = $__attributesOriginalc1838dab69175fa625a76ca35492c358; ?>
<?php unset($__attributesOriginalc1838dab69175fa625a76ca35492c358); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc1838dab69175fa625a76ca35492c358)): ?>
<?php $component = $__componentOriginalc1838dab69175fa625a76ca35492c358; ?>
<?php unset($__componentOriginalc1838dab69175fa625a76ca35492c358); ?>
<?php endif; ?>
          </div>
          <div class="subject-score"><?php echo e($grade->score); ?>%</div>
          <?php if (isset($component)) { $__componentOriginald52ffb795679e4442c150fd09ee85301 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald52ffb795679e4442c150fd09ee85301 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.grade-chip','data' => ['score' => $grade->score]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('grade-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['score' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($grade->score)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald52ffb795679e4442c150fd09ee85301)): ?>
<?php $attributes = $__attributesOriginald52ffb795679e4442c150fd09ee85301; ?>
<?php unset($__attributesOriginald52ffb795679e4442c150fd09ee85301); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald52ffb795679e4442c150fd09ee85301)): ?>
<?php $component = $__componentOriginald52ffb795679e4442c150fd09ee85301; ?>
<?php unset($__componentOriginald52ffb795679e4442c150fd09ee85301); ?>
<?php endif; ?>
          <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['color' => 'gray','style' => 'margin-left:6px;font-size:11px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => 'gray','style' => 'margin-left:6px;font-size:11px']); ?><?php echo e($grade->term); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div style="padding:20px;color:var(--muted);font-size:13px">No grade records yet.</div>
      <?php endif; ?>
    </div>
  </div>

  
  <div>
    
    <div class="card" style="margin-bottom:14px">
      <div class="card-header">
        <div class="card-title">Attendance</div>
        <a href="<?php echo e(route('attendance.index')); ?>" class="btn btn-ghost btn-sm">Mark →</a>
      </div>
      <div class="card-body">
        <?php if($student->attendance->isEmpty()): ?>
          <p style="color:var(--muted);font-size:13px">No attendance records yet.</p>
        <?php else: ?>
          <div style="display:flex;flex-wrap:wrap;gap:4px" role="list" aria-label="Recent attendance">
            <?php $__currentLoopData = $student->attendance->take(35); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $cls = match($rec->status) { 'Present'=>'att-P','Absent'=>'att-A','Late'=>'att-L',default=>'att-E' };
              $sym = match($rec->status) { 'Present'=>'P','Absent'=>'A','Late'=>'L',default=>'E' };
            ?>
            <div class="att-dot <?php echo e($cls); ?>"
              role="listitem"
              title="<?php echo e($rec->date->format('d M Y')); ?>: <?php echo e($rec->status); ?>">
              <?php echo e($sym); ?>

            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
          <div style="margin-top:10px;font-size:11.5px;color:var(--muted)">
            Last <?php echo e($student->attendance->count()); ?> records &nbsp;·&nbsp;
            <span style="color:var(--success)">P</span>=Present
            <span style="color:var(--danger);margin-left:4px">A</span>=Absent
            <span style="color:var(--warning);margin-left:4px">L</span>=Late
          </div>
        <?php endif; ?>
      </div>
    </div>

    
    <div class="card" style="margin-bottom:14px">
      <div class="card-body">
        <div style="font-size:12.5px;color:var(--muted);line-height:2">
          <div><strong style="color:var(--text2)">Enrolled:</strong> <?php echo e($student->created_at->format('d M Y')); ?></div>
          <div><strong style="color:var(--text2)">Last Updated:</strong> <?php echo e($student->updated_at->diffForHumans()); ?></div>
          <div><strong style="color:var(--text2)">Student ID:</strong> #<?php echo e($student->id); ?></div>
        </div>
      </div>
    </div>

    
    <div style="display:flex;flex-direction:column;gap:8px">
      <a href="<?php echo e(route('students.edit', $student)); ?>" class="btn btn-primary" style="justify-content:center">
        Edit Student
      </a>
      <a href="<?php echo e(route('students.index')); ?>" class="btn btn-outline" style="justify-content:center">
        ← All Students
      </a>
      <form method="POST" action="<?php echo e(route('students.destroy', $student)); ?>" id="profile-delete">
        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
        <button type="button"
          class="btn btn-ghost"
          style="width:100%;color:var(--danger);justify-content:center"
          onclick="confirmDelete(document.getElementById('profile-delete'), '<?php echo e(e($student->full_name)); ?>')">
          Delete Student
        </button>
      </form>
    </div>
  </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\eduvault-completee\resources\views/students/show.blade.php ENDPATH**/ ?>