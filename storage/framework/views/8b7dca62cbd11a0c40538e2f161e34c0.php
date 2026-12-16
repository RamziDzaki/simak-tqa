<?php $__env->startSection('content'); ?>
<style>
    .absensi-page { color: #111; }

    .absensi-page .absensi-header {
        display: grid;
        grid-template-columns: 70px repeat(3, 1fr);
        align-items: center;
        gap: 0;
        padding: 16px 24px;
        margin-bottom: 24px;
        border: 1px solid #d5efdc;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 3px 8px rgba(0, 100, 60, .18);
    }
    .absensi-page .absensi-back {
        display: flex;
        width: 52px;
        height: 52px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 22px;
        text-decoration: none;
    }
    .absensi-page .absensi-back:hover { background: #c9f3d7; color: #004b3d; }

    .absensi-page .absensi-header-item {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        text-align: left;
        padding: 0 12px;
    }
    .absensi-page .absensi-header-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        height: 46px;
        border-left: 1px solid #cfd8d3;
    }
    .absensi-page .absensi-header-item:first-of-type::before { display: none; }

    .absensi-page .absensi-header-icon {
        display: flex;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 20px;
    }
    .absensi-page .absensi-header-label {
        display: block;
        font-size: 12px;
        font-weight: 500;
        color: #555;
    }
    .absensi-page .absensi-header-item strong {
        display: block;
        font-size: 15px;
        font-weight: 700;
        color: #111;
    }

    .absensi-page .metode-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
        margin: 0 auto;
        max-width: 900px;
    }
    .absensi-page .metode-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 40px 30px;
        border: 1px solid #d5efdc;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 3px 8px rgba(0, 100, 60, .15);
        transition: transform .2s, box-shadow .2s;
    }
    .absensi-page .metode-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 14px rgba(0, 100, 60, .2);
    }
    .absensi-page .metode-icon {
        display: flex;
        width: 180px;
        height: 180px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        margin-bottom: 20px;
    }
    .absensi-page .metode-icon svg {
        width: 110px;
        height: 110px;
        display: block;
    }
    .absensi-page .metode-card h3 {
        margin: 0 0 8px;
        font-size: 20px;
        font-weight: 700;
        color: #111;
    }
    .absensi-page .metode-card p {
        margin: 0 0 22px;
        font-size: 13px;
        color: #555;
        line-height: 1.4;
    }
    .absensi-page .metode-btn {
        display: inline-flex;
        min-width: 180px;
        height: 44px;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #005C4B;
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: background-color .2s;
    }
    .absensi-page .metode-btn:hover { background: #004b3d; color: #fff; }

    @media (max-width: 767.98px) {
        .absensi-page .absensi-header {
            grid-template-columns: 52px repeat(3, 1fr);
            gap: 0;
            padding: 12px 14px;
        }
        .absensi-page .absensi-back { width: 42px; height: 42px; font-size: 18px; }
        .absensi-page .absensi-header-icon { width: 34px; height: 34px; flex-basis: 34px; font-size: 15px; }
        .absensi-page .absensi-header-item { gap: 6px; padding: 0 6px; }
        .absensi-page .absensi-header-item::before { height: 34px; }
        .absensi-page .absensi-header-label { font-size: 10px; }
        .absensi-page .absensi-header-item strong { font-size: 12px; }
        .absensi-page .metode-grid { grid-template-columns: 1fr; gap: 16px; }
        .absensi-page .metode-card { padding: 28px 20px; }
        .absensi-page .metode-icon { width: 130px; height: 130px; }
        .absensi-page .metode-icon svg { width: 80px; height: 80px; }
    }
</style>

<div class="absensi-page">
    <div class="absensi-header">
        <a href="<?php echo e(url('/guru/jadwal/'.$jadwal->id.'/pertemuan')); ?>" class="absensi-back" aria-label="Kembali ke pertemuan">
            <i class="fa-solid fa-arrow-left"></i>
        </a>

        <div class="absensi-header-item">
            <span class="absensi-header-icon"><i class="fa-solid fa-door-open"></i></span>
            <div>
                <span class="absensi-header-label">Kelas</span>
                <strong><?php echo e($jadwal->kelas); ?></strong>
            </div>
        </div>

        <div class="absensi-header-item">
            <span class="absensi-header-icon"><i class="fa-solid fa-book"></i></span>
            <div>
                <span class="absensi-header-label">Mata Pelajaran</span>
                <strong><?php echo e($jadwal->mata_pelajaran); ?></strong>
            </div>
        </div>

        <div class="absensi-header-item">
            <span class="absensi-header-icon"><i class="fa-regular fa-calendar"></i></span>
            <div>
                <span class="absensi-header-label">Tanggal</span>
                <strong><?php echo e(\Carbon\Carbon::parse($pertemuan->tanggal)->locale('id')->isoFormat('D MMM YYYY')); ?></strong>
            </div>
        </div>
    </div>

    <div class="metode-grid">
        <div class="metode-card">
            <div class="metode-icon">
                <svg width="201" height="201" viewBox="0 0 201 201" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <g clip-path="url(#clip0_119_962)">
                        <path d="M75.375 0H0V75.375H75.375V0ZM62.8125 62.8125H12.5625V12.5625H62.8125V62.8125Z" fill="#005C4B"/>
                        <path d="M25.125 25.125H50.25V50.25H25.125V25.125ZM0 201H75.375V125.625H0V201ZM12.5625 138.188H62.8125V188.438H12.5625V138.188Z" fill="#005C4B"/>
                        <path d="M25.125 150.75H50.25V175.875H25.125V150.75ZM125.625 0V75.375H201V0H125.625ZM188.438 62.8125H138.188V12.5625H188.438V62.8125Z" fill="#005C4B"/>
                        <path d="M150.75 25.125H175.875V50.25H150.75V25.125ZM25.125 87.9375H0V113.062H37.6875V100.5H25.125V87.9375ZM87.9375 113.062H113.062V138.188H87.9375V113.062ZM37.6875 87.9375H62.8125V100.5H37.6875V87.9375ZM113.062 150.75H87.9375V163.312H100.5V175.875H113.062V163.312V150.75ZM75.375 87.9375V100.5H62.8125V113.062H87.9375V87.9375H75.375ZM100.5 50.25H113.062V75.375H100.5V50.25ZM113.062 100.5V113.062H138.188V87.9375H100.5V100.5H113.062ZM87.9375 75.375H100.5V87.9375H87.9375V75.375ZM113.062 175.875H138.188V201H113.062V175.875ZM87.9375 175.875H100.5V201H87.9375V175.875ZM113.062 138.188H125.625V150.75H113.062V138.188ZM113.062 37.6875V12.5625H100.5V0H87.9375V50.25H100.5V37.6875H113.062ZM150.75 175.875H163.312V201H150.75V175.875ZM150.75 150.75H175.875V163.312H150.75V150.75ZM138.188 163.312H150.75V175.875H138.188V163.312ZM125.625 150.75H138.188V163.312H125.625V150.75ZM175.875 125.625V138.188H188.438V150.75H201V125.625H188.438H175.875ZM188.438 163.312H175.875V201H201V175.875H188.438V163.312ZM125.625 125.625V138.188H163.312V113.062H138.188V125.625H125.625ZM150.75 87.9375V100.5H175.875V113.062H201V87.9375H175.875H150.75Z" fill="#005C4B"/>
                    </g>
                    <defs>
                        <clipPath id="clip0_119_962">
                            <rect width="201" height="201" fill="white"/>
                        </clipPath>
                    </defs>
                </svg>
            </div>
            <h3>Absensi QR CODE</h3>
            <p>scan QR Code Santri untuk melakukan Absensi</p>
            <a href="<?php echo e(url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/scan')); ?>" class="metode-btn">Mulai Scan</a>
        </div>

        <div class="metode-card">
            <div class="metode-icon">
                <svg width="200" height="183" viewBox="0 0 200 183" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M141.874 69.0724C157.267 69.0724 172.03 75.0265 182.915 85.6249C193.799 96.2232 199.914 110.598 199.914 125.586C199.914 140.574 193.799 154.949 182.915 165.547C172.03 176.146 157.267 182.1 141.874 182.1C126.481 182.1 111.719 176.146 100.834 165.547C89.9497 154.949 83.8349 140.574 83.8349 125.586C83.8349 110.598 89.9497 96.2232 100.834 85.6249C111.719 75.0265 126.481 69.0724 141.874 69.0724ZM141.874 94.1896C140.164 94.1896 138.524 94.8511 137.314 96.0287C136.105 97.2063 135.426 98.8035 135.426 100.469V119.307H116.079C114.369 119.307 112.728 119.968 111.519 121.146C110.31 122.324 109.63 123.921 109.63 125.586C109.63 127.251 110.31 128.849 111.519 130.026C112.728 131.204 114.369 131.865 116.079 131.865H135.426V150.703C135.426 152.369 136.105 153.966 137.314 155.143C138.524 156.321 140.164 156.983 141.874 156.983C143.585 156.983 145.225 156.321 146.434 155.143C147.644 153.966 148.323 152.369 148.323 150.703V131.865H167.67C169.38 131.865 171.02 131.204 172.23 130.026C173.439 128.849 174.119 127.251 174.119 125.586C174.119 123.921 173.439 122.324 172.23 121.146C171.02 119.968 169.38 119.307 167.67 119.307H148.323V100.469C148.323 98.8035 147.644 97.2063 146.434 96.0287C145.225 94.8511 143.585 94.1896 141.874 94.1896ZM87.1625 81.631C76.6571 93.993 70.9179 109.541 70.9372 125.586C70.9372 131.677 71.7369 137.58 73.2588 143.193C68.2305 144.021 63.1392 144.433 58.0395 144.424C42.8848 144.424 28.7618 141.008 18.1986 134.754C7.62253 128.475 0 118.867 0 106.748C0 100.087 2.71772 93.698 7.55528 88.9876C12.3928 84.2772 18.954 81.631 25.7953 81.631H87.1625ZM58.0395 0C67.4464 0 76.468 3.63862 83.1196 10.1154C89.7713 16.5922 93.5081 25.3766 93.5081 34.5362C93.5081 43.6957 89.7713 52.4802 83.1196 58.9569C76.468 65.4337 67.4464 69.0724 58.0395 69.0724C48.6327 69.0724 39.6111 65.4337 32.9594 58.9569C26.3078 52.4802 22.5709 43.6957 22.5709 34.5362C22.5709 25.3766 26.3078 16.5922 32.9594 10.1154C39.6111 3.63862 48.6327 0 58.0395 0ZM141.9 12.5209C145.714 12.5176 149.492 13.2465 153.016 14.6658C156.541 16.0852 159.744 18.1672 162.442 20.7927C165.139 23.4183 167.279 26.5359 168.738 29.9673C170.197 33.3986 170.947 37.0765 170.946 40.7904C170.944 47.8082 168.248 54.5719 163.388 59.7539C156.431 57.6025 149.174 56.5096 141.874 56.5137C134.58 56.5068 127.328 57.5954 120.374 59.7413C116.615 55.6822 114.145 50.6496 113.262 45.2522C112.379 39.8549 113.121 34.324 115.398 29.3286C117.676 24.3332 121.391 20.0873 126.094 17.1044C130.797 14.1216 136.287 12.5296 141.9 12.5209Z" fill="#005C4B"/>
                </svg>
            </div>
            <h3>Absensi Manual</h3>
            <p>scan QR Code Santri untuk melakukan Absensi</p>
            <a href="<?php echo e(url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual')); ?>" class="metode-btn">Input Manual</a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.guru', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simak-tqa-mainff\resources\views/guru/pilih_absensi.blade.php ENDPATH**/ ?>