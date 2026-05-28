<?php $__env->startSection('title', 'Thư viện số | Bảng điều khiển'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-10 flex justify-between items-end">
        <div>
            <h2 class="text-4xl font-extrabold tracking-tight text-on-surface mb-2">Bảng điều khiển</h2>
            <p class="text-on-surface-variant max-w-md font-medium">Tổng quan hệ thống thư viện theo thời gian thực.</p>
        </div>
        <div class="flex gap-2">
            <span class="px-4 py-2 bg-surface-container-low rounded-full text-sm font-semibold flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                Thống kê trực tiếp
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <div class="group bg-surface-container-lowest p-6 rounded-xl shadow-[0px_20px_40px_rgba(44,47,49,0.06)] hover:scale-[1.02] transition-all relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <span class="material-symbols-outlined text-6xl" style="font-variation-settings:'FILL' 1;">book</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-primary-container/20 text-primary flex items-center justify-center mb-4">
                <span class="material-symbols-outlined">library_books</span>
            </div>
            <h3 class="text-on-surface-variant text-sm font-semibold uppercase tracking-wider mb-1">Tổng số sách</h3>
            <p class="text-3xl font-extrabold font-headline"><?php echo e(number_format($totalBooks)); ?></p>
            <div class="mt-4 flex items-center gap-1 text-xs text-on-surface-variant font-bold">
                <span class="material-symbols-outlined text-sm">inventory_2</span>
                Sẵn có: <?php echo e(number_format($quantityAvailable)); ?> / <?php echo e(number_format($quantityTotal)); ?>

            </div>
        </div>

        <div class="group bg-surface-container-lowest p-6 rounded-xl shadow-[0px_20px_40px_rgba(44,47,49,0.06)] hover:scale-[1.02] transition-all relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <span class="material-symbols-outlined text-6xl" style="font-variation-settings:'FILL' 1;">sync</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center mb-4">
                <span class="material-symbols-outlined">swap_horizontal_circle</span>
            </div>
            <h3 class="text-on-surface-variant text-sm font-semibold uppercase tracking-wider mb-1">Đang mượn</h3>
            <p class="text-3xl font-extrabold font-headline"><?php echo e(number_format($borrowed)); ?></p>
            <div class="mt-4 flex items-center gap-1 text-xs text-on-surface-variant font-bold">
                <span class="material-symbols-outlined text-sm">schedule</span>
                đến hạn hôm nay: <?php echo e(number_format($dueToday)); ?>

            </div>
        </div>

        <div class="group bg-surface-container-lowest p-6 rounded-xl shadow-[0px_20px_40px_rgba(44,47,49,0.06)] hover:scale-[1.02] transition-all relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <span class="material-symbols-outlined text-6xl" style="font-variation-settings:'FILL' 1;">person</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-tertiary-container/30 text-tertiary flex items-center justify-center mb-4">
                <span class="material-symbols-outlined">group</span>
            </div>
            <h3 class="text-on-surface-variant text-sm font-semibold uppercase tracking-wider mb-1">Người dùng</h3>
            <p class="text-3xl font-extrabold font-headline"><?php echo e(number_format($totalUsers)); ?></p>
            <div class="mt-4 flex items-center gap-1 text-xs text-on-surface-variant font-bold">
                <span class="material-symbols-outlined text-sm">person_add</span>
                đăng ký 7 ngày: <?php echo e(number_format($newUsersThisWeek)); ?>

            </div>
        </div>

        <div class="group bg-surface-container-lowest p-6 rounded-xl shadow-[0px_20px_40px_rgba(44,47,49,0.06)] hover:scale-[1.02] transition-all relative overflow-hidden border border-error/5">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <span class="material-symbols-outlined text-6xl text-error" style="font-variation-settings:'FILL' 1;">warning</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-error-container/20 text-error flex items-center justify-center mb-4">
                <span class="material-symbols-outlined">notification_important</span>
            </div>
            <h3 class="text-on-surface-variant text-sm font-semibold uppercase tracking-wider mb-1">Quá hạn</h3>
            <p class="text-3xl font-extrabold font-headline text-error"><?php echo e(number_format($overdue)); ?></p>
            <div class="mt-4 flex items-center gap-1 text-xs text-error font-bold">
                <span class="material-symbols-outlined text-sm">priority_high</span>
                Cần xử lý ngay
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-surface-container-lowest rounded-2xl p-8 shadow-[0px_20px_40px_rgba(44,47,49,0.06)]">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h3 class="text-xl font-bold font-headline">Hoạt động mượn/trả</h3>
                    <p class="text-sm text-on-surface-variant">Xu hướng mượn theo tháng (dữ liệu thật)</p>
                </div>
                <div class="flex items-center gap-2 p-1 bg-surface-container-low rounded-lg">
                    <button id="dashRange6m" class="px-4 py-1.5 bg-white shadow-sm rounded-md text-xs font-bold text-primary" type="button">6 tháng</button>
                    <button id="dashRange1y" class="px-4 py-1.5 text-xs font-bold text-on-surface-variant hover:text-primary transition-colors" type="button">1 năm</button>
                </div>
            </div>

            <div id="dashChart" class="h-64 px-2 sm:px-4 relative">
                <div id="dashChartTooltip" class="absolute z-10 hidden">
                    <div class="bg-on-surface text-white text-[11px] font-bold px-3 py-1.5 rounded-lg shadow-xl">
                        <span id="dashChartTooltipLabel">Thg 1</span>: <span id="dashChartTooltipValue">0</span>
                    </div>
                </div>
                <div id="dashChartCanvas" class="absolute inset-0 rounded-xl bg-surface-container-low/20"></div>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl p-8 shadow-[0px_20px_40px_rgba(44,47,49,0.06)]">
            <h3 class="text-xl font-bold font-headline mb-6">Hoạt động gần đây</h3>

            <div class="space-y-6">
                <?php $__empty_1 = true; $__currentLoopData = $recentBorrowings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex gap-4">
                        <div class="w-10 h-10 rounded-full bg-primary-container/20 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-primary text-sm">shopping_cart</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-on-surface"><?php echo e($b->status === 'returned' ? 'Đã trả sách' : 'Mượn mới'); ?></p>
                            <p class="text-xs text-on-surface-variant leading-relaxed">
                                "<?php echo e($b->first_detail?->book?->title); ?>" bởi <span class="text-primary"><?php echo e($b->user?->name); ?></span>
                            </p>
                            <p class="text-[10px] text-outline mt-1 uppercase font-bold">#<?php echo e($b->id); ?></p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-sm text-on-surface-variant">Chưa có hoạt động.</div>
                <?php endif; ?>
            </div>

            <a class="block w-full mt-8 py-3 bg-surface-container-low rounded-xl text-xs font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors text-center" href="<?php echo e(route('borrowings.index')); ?>">
                Xem toàn bộ lịch sử
            </a>
        </div>
    </div>

    <div class="mt-12">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-extrabold font-headline">Sách mới trong kho</h3>
            <a class="text-primary text-sm font-bold hover:underline" href="<?php echo e(route('books.index')); ?>">Xem danh sách</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php $__currentLoopData = $newBooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="group cursor-pointer">
                    <div class="aspect-[3/4] rounded-2xl overflow-hidden mb-4 relative shadow-lg group-hover:shadow-2xl group-hover:-translate-y-2 transition-all duration-300 bg-surface-container-high flex items-center justify-center">
                        <?php if($book->cover_image_path): ?>
                            <img alt="Ảnh bìa" class="w-full h-full object-cover" src="<?php echo e(asset('storage/'.$book->cover_image_path)); ?>"/>
                        <?php else: ?>
                            <div class="text-on-surface-variant text-xs font-bold">KHÔNG CÓ ẢNH</div>
                        <?php endif; ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-6">
                            <a class="w-full py-2 bg-white text-on-surface text-xs font-bold rounded-lg text-center" href="<?php echo e(route('books.edit', $book)); ?>">Xem chi tiết</a>
                        </div>
                        <div class="absolute top-4 right-4 bg-tertiary-container text-on-tertiary-container px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Mới</div>
                    </div>
                    <h4 class="font-bold text-on-surface mb-1"><?php echo e($book->title); ?></h4>
                    <p class="text-xs text-on-surface-variant font-medium"><?php echo e($book->author); ?></p>
                    <div class="mt-3 flex items-center gap-2">
                        <span class="px-2 py-0.5 bg-surface-container-high rounded text-[10px] font-bold text-on-surface-variant uppercase"><?php echo e($book->category?->name); ?></span>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <script>
      (function () {
        const btn6m = document.getElementById('dashRange6m');
        const btn1y = document.getElementById('dashRange1y');
        const chart = document.getElementById('dashChart');
        if (!btn6m || !btn1y || !chart) return;

        // Dữ liệu thật (từ database): số lượt mượn theo tháng dựa trên borrow_date
        const currentMonth = <?php echo json_encode($currentMonth, 15, 512) ?>;
        const data6m = <?php echo json_encode($chart6m, 15, 512) ?>;
        const data1y = <?php echo json_encode($chart1y, 15, 512) ?>;

        function withCurrentHighlight(items) {
          return (items || []).map((it) => ({
            ...it,
            highlight: Number(it.month) === Number(currentMonth),
          }));
        }

        function setActive(active) {
          const on = 'px-4 py-1.5 bg-white shadow-sm rounded-md text-xs font-bold text-primary';
          const off = 'px-4 py-1.5 text-xs font-bold text-on-surface-variant hover:text-primary transition-colors';
          btn6m.className = active === '6m' ? on : off;
          btn1y.className = active === '1y' ? on : off;
        }

        function render(rawItems) {
          const items = withCurrentHighlight(rawItems);
          // Render line chart bằng SVG để thể hiện xu hướng "đường đi"
          const canvas = document.getElementById('dashChartCanvas');
          const tip = document.getElementById('dashChartTooltip');
          const tipLabel = document.getElementById('dashChartTooltipLabel');
          const tipValue = document.getElementById('dashChartTooltipValue');
          if (!canvas || !tip || !tipLabel || !tipValue) return;

          // reset
          canvas.innerHTML = '';

          const W = canvas.clientWidth || 600;
          const H = canvas.clientHeight || 256;
          const padX = 18;
          const padTop = 18;
          const padBottom = 34;

          const max = Math.max(...items.map(i => i.value), 1);
          const min = 0;
          const innerW = Math.max(1, W - padX * 2);
          const innerH = Math.max(1, H - padTop - padBottom);

          const points = items.map((it, idx) => {
            const x = padX + (items.length === 1 ? innerW / 2 : (idx * innerW) / (items.length - 1));
            const y = padTop + (1 - (it.value - min) / (max - min || 1)) * innerH;
            return { x, y, it };
          });

          const svgNS = 'http://www.w3.org/2000/svg';
          const svg = document.createElementNS(svgNS, 'svg');
          svg.setAttribute('viewBox', `0 0 ${W} ${H}`);
          svg.setAttribute('width', '100%');
          svg.setAttribute('height', '100%');
          svg.style.display = 'block';

          // grid lines (3 lines)
          const grid = document.createElementNS(svgNS, 'g');
          grid.setAttribute('opacity', '0.55');
          [0.25, 0.5, 0.75].forEach((t) => {
            const y = padTop + t * innerH;
            const line = document.createElementNS(svgNS, 'line');
            line.setAttribute('x1', String(padX));
            line.setAttribute('x2', String(W - padX));
            line.setAttribute('y1', String(y));
            line.setAttribute('y2', String(y));
            line.setAttribute('stroke', 'rgba(171,173,175,0.35)');
            line.setAttribute('stroke-width', '1');
            grid.appendChild(line);
          });
          svg.appendChild(grid);

          // path
          const d = points.map((p, i) => `${i === 0 ? 'M' : 'L'} ${p.x.toFixed(2)} ${p.y.toFixed(2)}`).join(' ');

          // gradient fill
          const defs = document.createElementNS(svgNS, 'defs');
          const lg = document.createElementNS(svgNS, 'linearGradient');
          lg.setAttribute('id', 'dashLineFill');
          lg.setAttribute('x1', '0'); lg.setAttribute('y1', '0');
          lg.setAttribute('x2', '0'); lg.setAttribute('y2', '1');
          const s1 = document.createElementNS(svgNS, 'stop');
          s1.setAttribute('offset', '0%');
          s1.setAttribute('stop-color', 'rgba(0,87,189,0.22)');
          const s2 = document.createElementNS(svgNS, 'stop');
          s2.setAttribute('offset', '100%');
          s2.setAttribute('stop-color', 'rgba(0,87,189,0)');
          lg.appendChild(s1); lg.appendChild(s2);
          defs.appendChild(lg);
          svg.appendChild(defs);

          // area under line
          const area = document.createElementNS(svgNS, 'path');
          const baseY = padTop + innerH;
          const areaD = `${d} L ${points[points.length - 1].x.toFixed(2)} ${baseY.toFixed(2)} L ${points[0].x.toFixed(2)} ${baseY.toFixed(2)} Z`;
          area.setAttribute('d', areaD);
          area.setAttribute('fill', 'url(#dashLineFill)');
          svg.appendChild(area);

          // line stroke
          const path = document.createElementNS(svgNS, 'path');
          path.setAttribute('d', d);
          path.setAttribute('fill', 'none');
          path.setAttribute('stroke', '#0057bd');
          path.setAttribute('stroke-width', '3');
          path.setAttribute('stroke-linecap', 'round');
          path.setAttribute('stroke-linejoin', 'round');
          svg.appendChild(path);

          // points + hover targets
          const ptGroup = document.createElementNS(svgNS, 'g');
          points.forEach((p) => {
            const isHi = !!p.it.highlight;

            const hit = document.createElementNS(svgNS, 'circle');
            hit.setAttribute('cx', String(p.x));
            hit.setAttribute('cy', String(p.y));
            hit.setAttribute('r', '16');
            hit.setAttribute('fill', 'transparent');
            hit.style.cursor = 'pointer';

            const dot = document.createElementNS(svgNS, 'circle');
            dot.setAttribute('cx', String(p.x));
            dot.setAttribute('cy', String(p.y));
            dot.setAttribute('r', isHi ? '6' : '4.5');
            dot.setAttribute('fill', isHi ? '#0057bd' : '#ffffff');
            dot.setAttribute('stroke', '#0057bd');
            dot.setAttribute('stroke-width', isHi ? '3' : '2');

            const ring = document.createElementNS(svgNS, 'circle');
            ring.setAttribute('cx', String(p.x));
            ring.setAttribute('cy', String(p.y));
            ring.setAttribute('r', isHi ? '10' : '9');
            ring.setAttribute('fill', 'rgba(0,87,189,0.10)');
            ring.setAttribute('stroke', 'rgba(0,87,189,0.18)');
            ring.setAttribute('stroke-width', '1');

              const show = () => {
              tip.classList.remove('hidden');
              tipLabel.textContent = p.it.label;
                tipValue.textContent = `${p.it.value} lượt`;
              const rect = canvas.getBoundingClientRect();
              const left = (p.x / W) * rect.width;
              const top = (p.y / H) * rect.height;
              tip.style.left = `${Math.max(8, Math.min(rect.width - 90, left - 20))}px`;
              tip.style.top = `${Math.max(8, top - 44)}px`;
            };
            const hide = () => tip.classList.add('hidden');

            hit.addEventListener('mouseenter', show);
            hit.addEventListener('mousemove', show);
            hit.addEventListener('mouseleave', hide);
            hit.addEventListener('click', show);

            ptGroup.appendChild(ring);
            ptGroup.appendChild(dot);
            ptGroup.appendChild(hit);
          });
          svg.appendChild(ptGroup);

          // x labels
          const labels = document.createElementNS(svgNS, 'g');
          points.forEach((p) => {
            const t = document.createElementNS(svgNS, 'text');
            t.setAttribute('x', String(p.x));
            t.setAttribute('y', String(H - 12));
            t.setAttribute('text-anchor', 'middle');
            t.setAttribute('font-size', '11');
            t.setAttribute('font-weight', p.it.highlight ? '800' : '700');
            t.setAttribute('fill', p.it.highlight ? '#0057bd' : '#747779');
            t.textContent = p.it.label;
            labels.appendChild(t);
          });
          svg.appendChild(labels);

          canvas.appendChild(svg);
        }

        function switchTo(range) {
          setActive(range);
          render(range === '1y' ? data1y : data6m);
        }

        btn6m.addEventListener('click', () => switchTo('6m'));
        btn1y.addEventListener('click', () => switchTo('1y'));

        // Mặc định 6 tháng
        switchTo('6m');

        // re-render on resize (debounce)
        let t = 0;
        window.addEventListener('resize', () => {
          window.clearTimeout(t);
          t = window.setTimeout(() => {
            const is1y = btn1y.className.includes('bg-white');
            render(is1y ? data1y : data6m);
          }, 120);
        });
      })();
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', ['active' => 'dashboard', 'searchPlaceholder' => 'Tìm kiếm trong hệ thống...'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\13.10.5 DCCNTT\TruongHoc\cntt DA\DoAnChuyenNganh\LARAVEL\ThuVien\resources\views/dashboard.blade.php ENDPATH**/ ?>