<?php $__env->startSection('title', 'Grades'); ?>
<?php $__env->startSection('page-title', 'Grades'); ?>

<?php $__env->startSection('content'); ?>

<div data-tabs>
  <div class="tabs-nav" role="tablist" aria-label="Grade views">
    <button class="tab-btn active" role="tab" aria-selected="true"  aria-controls="tab-overview"      onclick="switchTab(this,'tab-overview')">Overview</button>
    <button class="tab-btn"        role="tab" aria-selected="false" aria-controls="tab-distribution"  onclick="switchTab(this,'tab-distribution')">Distribution</button>
  </div>

  
  <form method="GET" action="<?php echo e(route('grades.index')); ?>" class="filters-bar">
    <select class="form-select" name="term" onchange="this.form.submit()" aria-label="Filter by term" style="width:130px">
      <?php $__currentLoopData = $terms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($t); ?>" <?php if(request('term','Term 1') == $t): echo 'selected'; endif; ?>><?php echo e($t); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <select class="form-select" name="class" onchange="this.form.submit()" aria-label="Filter by class" style="width:130px">
      <option value="">All Classes</option>
      <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cls): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($cls); ?>" <?php if(request('class') === $cls): echo 'selected'; endif; ?>>Class <?php echo e($cls); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <?php if(request()->anyFilled(['class'])): ?>
      <a href="<?php echo e(route('grades.index', ['term' => request('term','Term 1')])); ?>" class="btn btn-ghost btn-sm">Clear</a>
    <?php endif; ?>
  </form>

  
  <?php if($subjectAverages->count()): ?>
  <div class="card" style="margin-bottom:20px">
    <div class="card-header">
      <div class="card-title">Subject Averages — <?php echo e(request('term','Term 1')); ?></div>
    </div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:20px">
        <?php $__currentLoopData = $subjectAverages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject => $avgScore): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $avgScore = round($avgScore, 1); ?>
        <div>
          <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:13px">
            <span style="font-weight:600;color:var(--text2)"><?php echo e($subject); ?></span>
            <span style="font-weight:700"><?php echo e($avgScore); ?>%</span>
          </div>
          <?php if (isset($component)) { $__componentOriginalc1838dab69175fa625a76ca35492c358 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc1838dab69175fa625a76ca35492c358 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.progress-bar','data' => ['value' => $avgScore,'label' => false]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('progress-bar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($avgScore),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false)]); ?>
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
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
  </div>
  <?php endif; ?>

  
  <div class="tab-pane active" id="tab-overview" role="tabpanel">
    <div class="card">
      <div class="card-header">
        <div class="card-title">All Students · <?php echo e(request('term','Term 1')); ?></div>
      </div>
      <div class="table-wrap">
        <?php if($students->isEmpty()): ?>
          <div class="empty-state">
            <div class="empty-state-icon">📊</div>
            <h3>No students found</h3>
            <p><a href="<?php echo e(route('students.create')); ?>" style="color:var(--primary)">Add students</a> to record grades.</p>
          </div>
        <?php else: ?>
        <table aria-label="Grade overview">
          <thead>
            <tr>
              <th>Student</th>
              <th>Class</th>
              <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <th><?php echo e($sub); ?></th>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <th>Average</th>
              <th>Grade</th>
            </tr>
          </thead>
          <tbody>
            <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $gradesBySubject = $student->grades->keyBy('subject');
              $termGrades = $student->grades->filter(fn($g) => $g->term === request('term','Term 1'));
              $termAvg = $termGrades->count() ? round($termGrades->avg('score'), 1) : 0;
            ?>
            <tr>
              <td>
                <div class="student-cell">
                  <?php if (isset($component)) { $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.avatar','data' => ['initials' => $student->initials,'id' => $student->id,'size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['initials' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($student->initials),'id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($student->id),'size' => 'sm']); ?>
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
                    <a href="<?php echo e(route('students.show', $student)); ?>"
                       class="student-name" style="color:inherit;text-decoration:none">
                      <?php echo e(e($student->full_name)); ?>

                    </a>
                    <div class="student-meta"><?php echo e($student->roll_number); ?></div>
                  </div>
                </div>
              </td>
              <td><?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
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
<?php endif; ?></td>

              <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $g = $gradesBySubject->get($sub); ?>
                <td>
                  <?php if($g): ?>
                    
                    <form method="POST"
                          action="<?php echo e(route('grades.update', $g)); ?>"
                          class="grade-inline-form">
                      <?php echo csrf_field(); ?>
                      <?php echo method_field('PATCH'); ?>
                      <input type="number"
                             name="score"
                             value="<?php echo e($g->score); ?>"
                             min="0" max="100" step="0.5"
                             class="score-input"
                             aria-label="<?php echo e($sub); ?> score for <?php echo e($student->full_name); ?>"
                             title="<?php echo e($sub); ?>: <?php echo e($g->score); ?>%">
                    </form>
                  <?php else: ?>
                    <span style="color:var(--muted)">—</span>
                  <?php endif; ?>
                </td>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

              <td style="font-weight:700;font-size:14px"><?php echo e($termAvg); ?>%</td>
              <td><?php if (isset($component)) { $__componentOriginald52ffb795679e4442c150fd09ee85301 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald52ffb795679e4442c150fd09ee85301 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.grade-chip','data' => ['score' => $termAvg]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('grade-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['score' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($termAvg)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald52ffb795679e4442c150fd09ee85301)): ?>
<?php $attributes = $__attributesOriginald52ffb795679e4442c150fd09ee85301; ?>
<?php unset($__attributesOriginald52ffb795679e4442c150fd09ee85301); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald52ffb795679e4442c150fd09ee85301)): ?>
<?php $component = $__componentOriginald52ffb795679e4442c150fd09ee85301; ?>
<?php unset($__componentOriginald52ffb795679e4442c150fd09ee85301); ?>
<?php endif; ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tbody>
        </table>
        <p style="padding:10px 16px;font-size:12px;color:var(--muted);border-top:1px solid var(--border)">
          💡 Click any score and press <kbd>Enter</kbd> or click away to save automatically.
        </p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  
  <div class="tab-pane" id="tab-distribution" role="tabpanel">
    <div class="card" style="max-width:560px">
      <div class="card-header"><div class="card-title">Grade Distribution — <?php echo e(request('term','Term 1')); ?></div></div>
      <div class="card-body">
        <?php $total = array_sum($distribution); ?>
        <?php $__currentLoopData = $distribution; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
          $pct = $total ? round($count / $total * 100) : 0;
          $barColors = ['A'=>'green','B'=>'blue','C'=>'blue','D'=>'amber','F'=>'red'];
          $col = $barColors[$label] ?? 'blue';
        ?>
        <div class="dist-row">
          <div class="dist-label">
            <span style="font-weight:700">Grade <?php echo e($label); ?></span>
            <span><?php echo e($count); ?> <?php echo e(Str::plural('student', $count)); ?> (<?php echo e($pct); ?>%)</span>
          </div>
          <?php if (isset($component)) { $__componentOriginalc1838dab69175fa625a76ca35492c358 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc1838dab69175fa625a76ca35492c358 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.progress-bar','data' => ['value' => $pct,'color' => ''.e($col).'','label' => false,'height' => '10px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('progress-bar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pct),'color' => ''.e($col).'','label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'height' => '10px']); ?>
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
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border);font-size:13px;color:var(--muted)">
          Total: <strong style="color:var(--text)"><?php echo e($total); ?></strong> students
          <?php if($total > 0): ?>
            &nbsp;·&nbsp; Pass rate: <strong style="color:var(--success)"><?php echo e(round(($distribution['A'] + $distribution['B'] + $distribution['C'] + $distribution['D']) / $total * 100)); ?>%</strong>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  // Re-apply score coloring after page loads (handles server-side repopulated values)
  document.querySelectorAll('.grade-inline-form .score-input').forEach(inp => colorScore(inp));
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\studentsmanagments_laravel\eduvault-completee\resources\views/grades/index.blade.php ENDPATH**/ ?>