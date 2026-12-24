@extends('layouts.app')

@section('content')
@php
    $tabAktif = request()->query('tab', 'pengaturan');
    $urlPertemuan = url('/admin/jadwal/'.$kelas->id.'/daftar-pertemuan');
    $urlDestroy = url('/admin/jadwal');
    $totalPertemuan = \App\Models\Pertemuan::whereIn('jadwal_id', $jadwals->pluck('id'))->count();
    $jumlahSantri = \App\Models\Santri::query()->where('kelas', $kelas->nama_kelas)->count();
    $jam = fn ($waktu) => \Carbon\Carbon::parse($waktu)->format('H:i');
@endphp

<style>
    /* ==================== Desktop - 11 ==================== */
    .atur-jadwal-page { --u:var(--u-figma); width:calc(997 * var(--u)); margin:calc(5 * var(--u)) 0 0 calc(1 * var(--u)); color:#182433; }
    .atur-jadwal-page *, .atur-jadwal-page *::before, .atur-jadwal-page *::after { box-sizing:border-box; }
    .atur-jadwal-page svg { display:block; flex:none; }
    .atur-jadwal-page .page-alert { margin-bottom:14px; padding:12px 16px; border-radius:8px; }
    .atur-jadwal-page .validation-list { margin:0; padding-left:20px; }
    .atur-jadwal-page .alert-error, .atur-jadwal-page .alert-danger { border:1px solid #fca5a5; background:#fef2f2; color:#b91c1c; }
    .atur-jadwal-page .alert-success { border:1px solid #86efac; background:#f0fdf4; color:#166534; }
    .atur-jadwal-page .page-header { display:flex; align-items:flex-start; gap:calc(22 * var(--u)); height:calc(135 * var(--u)); margin-left:calc(-13 * var(--u)); }
    .atur-jadwal-page .back-button { display:flex; flex:none; align-items:center; justify-content:center; width:calc(99 * var(--u)); height:calc(99 * var(--u)); border-radius:50%; background:#e5f4f1; }
    .atur-jadwal-page .back-button svg { width:calc(38 * var(--u)); height:calc(34 * var(--u)); }
    .atur-jadwal-page .page-title { margin:calc(21 * var(--u)) 0 0; color:#182433; font-size:calc(31 * var(--u)); font-weight:700; line-height:1.18; }
    .atur-jadwal-page .page-subtitle { margin:0; font-size:calc(20 * var(--u)); font-weight:600; line-height:1.4; }
    .atur-jadwal-page .tabs { display:flex; margin-bottom:calc(13 * var(--u)); }
    .atur-jadwal-page .tab-item { display:flex; align-items:center; justify-content:center; width:calc(264 * var(--u)); height:calc(57 * var(--u)); border:1px solid #dce2e7; border-radius:calc(7 * var(--u)); background:#fff; color:#465362; font-size:calc(17 * var(--u)); font-weight:600; text-decoration:none; }
    .atur-jadwal-page .tab-item.aktif { border-color:#0c6b53; background:#0c6b53; color:#fff; }
    .atur-jadwal-page .kartu { border:1px solid #dce2e7; border-radius:calc(10 * var(--u)); background:#fff; box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.5); }
    .atur-jadwal-page .info-kelas { display:flex; align-items:center; height:calc(117 * var(--u)); margin-bottom:calc(19 * var(--u)); padding-left:calc(32 * var(--u)); }
    .atur-jadwal-page .info-kelas .ikon { display:flex; flex:none; align-items:center; justify-content:center; width:calc(78 * var(--u)); height:calc(71 * var(--u)); border-radius:calc(15 * var(--u)); background:#e5f4f1; }
    .atur-jadwal-page .info-kelas .ikon svg { width:calc(35 * var(--u)); height:calc(42 * var(--u)); }
    .atur-jadwal-page .info-kelas .nama { display:flex; flex-direction:column; gap:calc(5 * var(--u)); width:calc(480 * var(--u)); padding-left:calc(20 * var(--u)); font-size:calc(16 * var(--u)); line-height:1.45; }
    .atur-jadwal-page .info-kelas .nama strong { font-weight:700; }
    .atur-jadwal-page .info-kelas .nama small { font-size:calc(14 * var(--u)); font-weight:600; }
    .atur-jadwal-page .info-stat { display:flex; align-items:center; width:calc(197 * var(--u)); height:calc(78 * var(--u)); border-left:calc(2 * var(--u)) solid #000; padding-left:calc(30 * var(--u)); }
    .atur-jadwal-page .info-stat > svg { width:calc(31 * var(--u)); height:calc(25 * var(--u)); margin-right:calc(24 * var(--u)); }
    .atur-jadwal-page .info-stat:last-child > svg { width:calc(23 * var(--u)); height:calc(25 * var(--u)); margin-right:calc(28 * var(--u)); }
    .atur-jadwal-page .info-stat div { display:flex; flex-direction:column; align-items:center; margin-top:calc(-8 * var(--u)); line-height:1.4; }
    .atur-jadwal-page .info-stat small { font-size:calc(14 * var(--u)); font-weight:600; white-space:nowrap; }
    .atur-jadwal-page .info-stat strong { font-size:calc(20 * var(--u)); font-weight:700; }
    .atur-jadwal-page .period-card { position:relative; height:calc(190 * var(--u)); margin-bottom:calc(19 * var(--u)); }
    .atur-jadwal-page .period-card::after { content:''; position:absolute; left:calc(522 * var(--u)); top:calc(10 * var(--u)); width:calc(2 * var(--u)); height:calc(168 * var(--u)); background:#000; }
    .atur-jadwal-page .period-title { position:absolute; left:calc(23 * var(--u)); top:calc(13 * var(--u)); margin:0; font-size:calc(18 * var(--u)); font-weight:700; line-height:1.5; }
    .atur-jadwal-page .period-fields { position:absolute; left:calc(23 * var(--u)); top:calc(63 * var(--u)); display:grid; grid-template-columns:calc(123 * var(--u)) calc(123 * var(--u)) calc(113 * var(--u)) calc(114 * var(--u)); column-gap:calc(6 * var(--u)); }
    .atur-jadwal-page .period-fields .form-field:nth-child(3) { margin-left:calc(-2 * var(--u)); }
    .atur-jadwal-page .form-field label { display:block; margin:0 0 calc(4 * var(--u)); font-size:calc(13 * var(--u)); font-weight:600; line-height:calc(18 * var(--u)); white-space:nowrap; }
    .atur-jadwal-page .form-field .form-control { width:100%; height:calc(51 * var(--u)); min-height:0; padding:0 calc(8 * var(--u)); border:1px solid #dce2e7; border-radius:calc(10 * var(--u)); background-color:#fff; color:#182433; font-size:calc(14 * var(--u)); font-weight:600; }
    .atur-jadwal-page .form-field .form-control:focus { border-color:#0c6b53; box-shadow:none; }
    .atur-jadwal-page input[type="date"] { position:relative; padding:0 0 0 calc(5 * var(--u)); font-size:calc(11 * var(--u)); letter-spacing:calc(-.3 * var(--u)); background:#fff url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20viewBox%3D%22531.63%20571.63%2029.75%2029.75%22%20fill%3D%22none%22%3E%3Cpath%20d%3D%22M535.708%20585.729C535.708%20585.32%20535.87%20584.928%20536.16%20584.639C536.449%20584.35%20536.841%20584.188%20537.25%20584.188H538.791C539.2%20584.188%20539.592%20584.35%20539.881%20584.639C540.171%20584.928%20540.333%20585.32%20540.333%20585.729V587.271C540.333%20587.68%20540.171%20588.072%20539.881%20588.361C539.592%20588.65%20539.2%20588.812%20538.791%20588.812H537.25C536.841%20588.812%20536.449%20588.65%20536.16%20588.361C535.87%20588.072%20535.708%20587.68%20535.708%20587.271V585.729ZM538.791%20585.729V587.271H537.25V585.729H538.791ZM543.416%20584.188C543.007%20584.188%20542.615%20584.35%20542.326%20584.639C542.037%20584.928%20541.875%20585.32%20541.875%20585.729V587.271C541.875%20587.68%20542.037%20588.072%20542.326%20588.361C542.615%20588.65%20543.007%20588.812%20543.416%20588.812H544.958C545.367%20588.812%20545.759%20588.65%20546.048%20588.361C546.337%20588.072%20546.5%20587.68%20546.5%20587.271V585.729C546.5%20585.32%20546.337%20584.928%20546.048%20584.639C545.759%20584.35%20545.367%20584.188%20544.958%20584.188H543.416ZM544.958%20585.729H543.416V587.271H544.958V585.729ZM548.041%20585.729C548.041%20585.32%20548.204%20584.928%20548.493%20584.639C548.782%20584.35%20549.174%20584.188%20549.583%20584.188H551.125C551.534%20584.188%20551.926%20584.35%20552.215%20584.639C552.504%20584.928%20552.666%20585.32%20552.666%20585.729V587.271C552.666%20587.68%20552.504%20588.072%20552.215%20588.361C551.926%20588.65%20551.534%20588.812%20551.125%20588.812H549.583C549.174%20588.812%20548.782%20588.65%20548.493%20588.361C548.204%20588.072%20548.041%20587.68%20548.041%20587.271V585.729ZM549.583%20585.729H551.125V587.271H549.583V585.729ZM537.25%20590.354C536.841%20590.354%20536.449%20590.517%20536.16%20590.806C535.87%20591.095%20535.708%20591.487%20535.708%20591.896V593.438C535.708%20593.846%20535.87%20594.239%20536.16%20594.528C536.449%20594.817%20536.841%20594.979%20537.25%20594.979H538.791C539.2%20594.979%20539.592%20594.817%20539.881%20594.528C540.171%20594.239%20540.333%20593.846%20540.333%20593.438V591.896C540.333%20591.487%20540.171%20591.095%20539.881%20590.806C539.592%20590.517%20539.2%20590.354%20538.791%20590.354H537.25ZM537.25%20591.896V593.438H538.791V591.896H537.25ZM541.875%20591.896C541.875%20591.487%20542.037%20591.095%20542.326%20590.806C542.615%20590.517%20543.007%20590.354%20543.416%20590.354H544.958C545.367%20590.354%20545.759%20590.517%20546.048%20590.806C546.337%20591.095%20546.5%20591.487%20546.5%20591.896V593.438C546.5%20593.846%20546.337%20594.239%20546.048%20594.528C545.759%20594.817%20545.367%20594.979%20544.958%20594.979H543.416C543.007%20594.979%20542.615%20594.817%20542.326%20594.528C542.037%20594.239%20541.875%20593.846%20541.875%20593.438V591.896ZM543.416%20591.896H544.958V593.438H543.416V591.896Z%22%20fill-rule%3D%22evenodd%22%20clip-rule%3D%22evenodd%22%20fill%3D%22black%22/%3E%3Cpath%20d%3D%22M554.979%20592.281C555.183%20592.281%20555.379%20592.362%20555.524%20592.507C555.668%20592.652%20555.75%20592.848%20555.75%20593.052V594.66L556.295%20595.205C556.435%20595.35%20556.513%20595.545%20556.511%20595.747C556.509%20595.949%20556.428%20596.143%20556.285%20596.286C556.142%20596.429%20555.949%20596.51%20555.747%20596.511C555.545%20596.513%20555.35%20596.435%20555.205%20596.295L554.208%20595.298V593.052C554.208%20592.848%20554.289%20592.652%20554.434%20592.507C554.578%20592.362%20554.774%20592.281%20554.979%20592.281Z%22%20fill%3D%22black%22/%3E%3Cpath%20d%3D%22M537.25%20573.396C537.25%20573.191%20537.331%20572.995%20537.476%20572.851C537.62%20572.706%20537.816%20572.625%20538.021%20572.625C538.225%20572.625%20538.421%20572.706%20538.566%20572.851C538.71%20572.995%20538.792%20573.191%20538.792%20573.396V577.25C538.792%20577.454%20538.71%20577.651%20538.566%20577.795C538.421%20577.94%20538.225%20578.021%20538.021%20578.021C537.816%20578.021%20537.62%20577.94%20537.476%20577.795C537.331%20577.651%20537.25%20577.454%20537.25%20577.25V576.479H534.938C534.733%20576.479%20534.537%20576.56%20534.392%20576.705C534.248%20576.849%20534.167%20577.046%20534.167%20577.25V580.333H554.208V577.25C554.208%20577.046%20554.127%20576.849%20553.983%20576.705C553.838%20576.56%20553.642%20576.479%20553.438%20576.479H551.125V574.938H553.438C554.051%20574.938%20554.639%20575.181%20555.073%20575.615C555.506%20576.048%20555.75%20576.637%20555.75%20577.25V589.637C557.1%20589.832%20558.326%20590.532%20559.182%20591.594C560.037%20592.657%20560.458%20594.004%20560.361%20595.365C560.263%20596.725%20559.654%20597.999%20558.655%20598.928C557.657%20599.858%20556.343%20600.375%20554.979%20600.375C554.109%20600.376%20553.252%20600.166%20552.481%20599.763C551.71%20599.36%20551.047%20598.777%20550.551%20598.062H534.938C534.324%20598.062%20533.736%20597.819%20533.302%20597.385C532.869%20596.952%20532.625%20596.363%20532.625%20595.75V577.25C532.625%20576.637%20532.869%20576.048%20533.302%20575.615C533.736%20575.181%20534.324%20574.938%20534.938%20574.938H537.25V573.396ZM549.583%20594.979C549.583%20593.681%20550.05%20592.427%20550.9%20591.446C551.749%20590.465%20552.924%20589.823%20554.208%20589.637V581.875H534.167V595.75C534.167%20595.954%20534.248%20596.151%20534.392%20596.295C534.537%20596.44%20534.733%20596.521%20534.938%20596.521H549.807C549.658%20596.02%20549.583%20595.501%20549.583%20594.979ZM554.979%20598.833C556.001%20598.833%20556.982%20598.427%20557.704%20597.704C558.427%20596.982%20558.833%20596.001%20558.833%20594.979C558.833%20593.957%20558.427%20592.977%20557.704%20592.254C556.982%20591.531%20556.001%20591.125%20554.979%20591.125C553.957%20591.125%20552.977%20591.531%20552.254%20592.254C551.531%20592.977%20551.125%20593.957%20551.125%20594.979C551.125%20596.001%20551.531%20596.982%20552.254%20597.704C552.977%20598.427%20553.957%20598.833%20554.979%20598.833Z%22%20fill-rule%3D%22evenodd%22%20clip-rule%3D%22evenodd%22%20fill%3D%22black%22/%3E%3Cpath%20d%3D%22M548.812%20578.021C548.608%20578.021%20548.412%20577.94%20548.267%20577.795C548.123%20577.651%20548.041%20577.454%20548.041%20577.25V576.479H540.333V574.938H548.041V573.396C548.041%20573.191%20548.123%20572.995%20548.267%20572.851C548.412%20572.706%20548.608%20572.625%20548.812%20572.625C549.017%20572.625%20549.213%20572.706%20549.357%20572.851C549.502%20572.995%20549.583%20573.191%20549.583%20573.396V577.25C549.583%20577.454%20549.502%20577.651%20549.357%20577.795C549.213%20577.94%20549.017%20578.021%20548.812%20578.021Z%22%20fill%3D%22black%22/%3E%3C/svg%3E") no-repeat right calc(3 * var(--u)) center / calc(26 * var(--u)) calc(26 * var(--u)); }
    .atur-jadwal-page #tgl_selesai { background-image:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20viewBox%3D%22658%20569%2032.5%2031.5%22%20fill%3D%22none%22%3E%3Cpath%20d%3D%22M662.39%20583.931C662.39%20583.496%20662.568%20583.079%20662.886%20582.772C663.204%20582.464%20663.635%20582.292%20664.084%20582.292H665.779C666.228%20582.292%20666.659%20582.464%20666.977%20582.772C667.294%20583.079%20667.473%20583.496%20667.473%20583.931V585.569C667.473%20586.004%20667.294%20586.421%20666.977%20586.728C666.659%20587.036%20666.228%20587.208%20665.779%20587.208H664.084C663.635%20587.208%20663.204%20587.036%20662.886%20586.728C662.568%20586.421%20662.39%20586.004%20662.39%20585.569V583.931ZM665.779%20583.931V585.569H664.084V583.931H665.779ZM670.862%20582.292C670.412%20582.292%20669.981%20582.464%20669.664%20582.772C669.346%20583.079%20669.167%20583.496%20669.167%20583.931V585.569C669.167%20586.004%20669.346%20586.421%20669.664%20586.728C669.981%20587.036%20670.412%20587.208%20670.862%20587.208H672.556C673.006%20587.208%20673.437%20587.036%20673.754%20586.728C674.072%20586.421%20674.251%20586.004%20674.251%20585.569V583.931C674.251%20583.496%20674.072%20583.079%20673.754%20582.772C673.437%20582.464%20673.006%20582.292%20672.556%20582.292H670.862ZM672.556%20583.931H670.862V585.569H672.556V583.931ZM675.945%20583.931C675.945%20583.496%20676.124%20583.079%20676.441%20582.772C676.759%20582.464%20677.19%20582.292%20677.64%20582.292H679.334C679.783%20582.292%20680.214%20582.464%20680.532%20582.772C680.85%20583.079%20681.029%20583.496%20681.029%20583.931V585.569C681.029%20586.004%20680.85%20586.421%20680.532%20586.728C680.214%20587.036%20679.783%20587.208%20679.334%20587.208H677.64C677.19%20587.208%20676.759%20587.036%20676.441%20586.728C676.124%20586.421%20675.945%20586.004%20675.945%20585.569V583.931ZM677.64%20583.931H679.334V585.569H677.64V583.931ZM664.084%20588.847C663.635%20588.847%20663.204%20589.02%20662.886%20589.327C662.568%20589.635%20662.39%20590.051%20662.39%20590.486V592.125C662.39%20592.56%20662.568%20592.976%20662.886%20593.284C663.204%20593.591%20663.635%20593.764%20664.084%20593.764H665.779C666.228%20593.764%20666.659%20593.591%20666.977%20593.284C667.294%20592.976%20667.473%20592.56%20667.473%20592.125V590.486C667.473%20590.051%20667.294%20589.635%20666.977%20589.327C666.659%20589.02%20666.228%20588.847%20665.779%20588.847H664.084ZM664.084%20590.486V592.125H665.779V590.486H664.084ZM669.167%20590.486C669.167%20590.051%20669.346%20589.635%20669.664%20589.327C669.981%20589.02%20670.412%20588.847%20670.862%20588.847H672.556C673.006%20588.847%20673.437%20589.02%20673.754%20589.327C674.072%20589.635%20674.251%20590.051%20674.251%20590.486V592.125C674.251%20592.56%20674.072%20592.976%20673.754%20593.284C673.437%20593.591%20673.006%20593.764%20672.556%20593.764H670.862C670.412%20593.764%20669.981%20593.591%20669.664%20593.284C669.346%20592.976%20669.167%20592.56%20669.167%20592.125V590.486ZM670.862%20590.486H672.556V592.125H670.862V590.486Z%22%20fill-rule%3D%22evenodd%22%20clip-rule%3D%22evenodd%22%20fill%3D%22black%22/%3E%3Cpath%20d%3D%22M683.569%20590.896C683.794%20590.896%20684.009%20590.982%20684.168%20591.136C684.327%20591.29%20684.416%20591.498%20684.416%20591.715V593.425L685.015%20594.004C685.169%20594.159%20685.255%20594.366%20685.253%20594.58C685.251%20594.795%20685.162%20595.001%20685.005%20595.153C684.848%20595.305%20684.635%20595.391%20684.413%20595.393C684.191%20595.395%20683.977%20595.312%20683.817%20595.163L682.722%20594.103V591.715C682.722%20591.498%20682.811%20591.29%20682.97%20591.136C683.129%20590.982%20683.344%20590.896%20683.569%20590.896Z%22%20fill%3D%22black%22/%3E%3Cpath%20d%3D%22M664.083%20570.819C664.083%20570.602%20664.173%20570.394%20664.331%20570.24C664.49%20570.086%20664.706%20570%20664.931%20570C665.155%20570%20665.371%20570.086%20665.53%20570.24C665.689%20570.394%20665.778%20570.602%20665.778%20570.819V574.917C665.778%20575.134%20665.689%20575.342%20665.53%20575.496C665.371%20575.65%20665.155%20575.736%20664.931%20575.736C664.706%20575.736%20664.49%20575.65%20664.331%20575.496C664.173%20575.342%20664.083%20575.134%20664.083%20574.917V574.097H661.542C661.317%20574.097%20661.101%20574.184%20660.943%20574.337C660.784%20574.491%20660.694%20574.699%20660.694%20574.917V578.194H682.722V574.917C682.722%20574.699%20682.633%20574.491%20682.474%20574.337C682.315%20574.184%20682.1%20574.097%20681.875%20574.097H679.333V572.458H681.875C682.549%20572.458%20683.196%20572.717%20683.672%20573.178C684.149%20573.639%20684.417%20574.265%20684.417%20574.917V588.085C685.901%20588.293%20687.248%20589.036%20688.188%20590.166C689.129%20591.295%20689.592%20592.727%20689.484%20594.174C689.377%20595.62%20688.707%20596.974%20687.61%20597.962C686.512%20598.95%20685.069%20599.5%20683.569%20599.5C682.613%20599.501%20681.671%20599.278%20680.823%20598.849C679.976%20598.421%20679.248%20597.801%20678.702%20597.042H661.542C660.868%20597.042%20660.221%20596.783%20659.744%20596.322C659.268%20595.861%20659%20595.235%20659%20594.583V574.917C659%20574.265%20659.268%20573.639%20659.744%20573.178C660.221%20572.717%20660.868%20572.458%20661.542%20572.458H664.083V570.819ZM677.639%20593.764C677.639%20592.384%20678.152%20591.051%20679.086%20590.008C680.019%20588.965%20681.31%20588.282%20682.722%20588.085V579.833H660.694V594.583C660.694%20594.801%20660.784%20595.009%20660.943%20595.163C661.101%20595.316%20661.317%20595.403%20661.542%20595.403H677.885C677.721%20594.871%20677.638%20594.319%20677.639%20593.764ZM683.569%20597.861C684.693%20597.861%20685.77%20597.429%20686.565%20596.661C687.359%20595.893%20687.806%20594.851%20687.806%20593.764C687.806%20592.677%20687.359%20591.635%20686.565%20590.867C685.77%20590.098%20684.693%20589.667%20683.569%20589.667C682.446%20589.667%20681.368%20590.098%20680.574%20590.867C679.78%20591.635%20679.333%20592.677%20679.333%20593.764C679.333%20594.851%20679.78%20595.893%20680.574%20596.661C681.368%20597.429%20682.446%20597.861%20683.569%20597.861Z%22%20fill-rule%3D%22evenodd%22%20clip-rule%3D%22evenodd%22%20fill%3D%22black%22/%3E%3Cpath%20d%3D%22M676.791%20575.736C676.566%20575.736%20676.351%20575.65%20676.192%20575.496C676.033%20575.342%20675.944%20575.134%20675.944%20574.917V574.097H667.472V572.458H675.944V570.819C675.944%20570.602%20676.033%20570.394%20676.192%20570.24C676.351%20570.086%20676.566%20570%20676.791%20570C677.016%20570%20677.231%20570.086%20677.39%20570.24C677.549%20570.394%20677.638%20570.602%20677.638%20570.819V574.917C677.638%20575.134%20677.549%20575.342%20677.39%20575.496C677.231%20575.65%20677.016%20575.736%20676.791%20575.736Z%22%20fill%3D%22black%22/%3E%3C/svg%3E"); background-size:calc(28 * var(--u)) calc(28 * var(--u)); background-position:right calc(2 * var(--u)) center; }
    .atur-jadwal-page input[type="date"]::-webkit-calendar-picker-indicator { position:absolute; right:0; top:0; width:calc(42 * var(--u)); height:100%; margin:0; padding:0; opacity:0; cursor:pointer; }
    .atur-jadwal-page input[type="time"]::-webkit-calendar-picker-indicator { display:none; }
    .atur-jadwal-page .generate-controls .form-field { position:absolute; left:calc(535 * var(--u)); top:calc(64 * var(--u)); width:calc(99 * var(--u)); }
    .atur-jadwal-page .generate-controls .form-field .form-control { width:calc(88 * var(--u)); margin-left:calc(11 * var(--u)); padding:0 calc(4 * var(--u)); font-size:calc(20 * var(--u)); text-align:center; }
    .atur-jadwal-page .generate-note { position:absolute; left:calc(535 * var(--u)); top:calc(143 * var(--u)); width:calc(160 * var(--u)); margin:0; font-size:calc(11 * var(--u)); font-weight:600; line-height:calc(17 * var(--u)); }
    .atur-jadwal-page .btn-simpan, .atur-jadwal-page .btn-generate { position:absolute; display:flex; align-items:center; border-radius:calc(7 * var(--u)); font-family:inherit; font-weight:600; white-space:nowrap; cursor:pointer; }
    .atur-jadwal-page .btn-simpan { left:calc(640 * var(--u)); top:calc(87 * var(--u)); width:calc(142 * var(--u)); height:calc(51 * var(--u)); gap:calc(10 * var(--u)); padding:0 0 0 calc(20 * var(--u)); border:1px solid #dce2e7; background:#eef1f4; color:#465362; font-size:calc(16 * var(--u)); }
    .atur-jadwal-page .btn-simpan:hover { background:#e2e6ea; }
    .atur-jadwal-page .btn-simpan svg { width:calc(32 * var(--u)); height:calc(32 * var(--u)); }
    .atur-jadwal-page .btn-generate { left:calc(793 * var(--u)); top:calc(86 * var(--u)); justify-content:center; gap:calc(11 * var(--u)); width:calc(186 * var(--u)); height:calc(57 * var(--u)); padding:0; border:0; background:#0c6b53; color:#fff; font-size:calc(14 * var(--u)); }
    .atur-jadwal-page .btn-generate:hover { background:#0a5a46; }
    .atur-jadwal-page .btn-generate svg { width:calc(24 * var(--u)); height:calc(24 * var(--u)); }
    .atur-jadwal-page .table-jadwal { min-height:calc(327 * var(--u)); overflow:hidden; }
    .atur-jadwal-page .judul { display:flex; align-items:flex-start; justify-content:space-between; height:calc(76 * var(--u)); padding:calc(9 * var(--u)) calc(20 * var(--u)) 0 calc(10 * var(--u)); }
    .atur-jadwal-page .judul h6 { margin:calc(16 * var(--u)) 0 0; font-size:calc(20 * var(--u)); font-weight:700; line-height:1.5; }
    .atur-jadwal-page .btn-tambah { width:calc(228 * var(--u)); height:calc(57 * var(--u)); padding:0; border:0; border-radius:calc(7 * var(--u)); background:#0c6b53; color:#fff; font-family:inherit; font-size:calc(17 * var(--u)); font-weight:600; cursor:pointer; }
    .atur-jadwal-page .btn-tambah:hover { background:#0a5a46; }
    .atur-jadwal-page .table-scroll { overflow-x:auto; padding-bottom:calc(40 * var(--u)); }
    .atur-jadwal-page .table-jadwal table { width:100%; border-collapse:collapse; table-layout:fixed; }
    .atur-jadwal-page .table-jadwal th { height:calc(76 * var(--u)); padding:0; background:#f1f7f5; color:#0c6b53; font-size:calc(20 * var(--u)); font-weight:700; text-align:center; white-space:nowrap; }
    .atur-jadwal-page .table-jadwal th:nth-child(1) { width:14.3%; }
    .atur-jadwal-page .table-jadwal th:nth-child(2) { width:19.7%; }
    .atur-jadwal-page .table-jadwal th:nth-child(3) { width:21.1%; }
    .atur-jadwal-page .table-jadwal th:nth-child(4) { width:24.8%; }
    .atur-jadwal-page .table-jadwal th:nth-child(5) { width:20.1%; }
    .atur-jadwal-page .table-jadwal td { height:calc(66 * var(--u)); padding:0 calc(6 * var(--u)); border-bottom:calc(2 * var(--u)) solid #e9edf0; font-size:calc(16 * var(--u)); font-weight:600; text-align:center; vertical-align:middle; overflow-wrap:anywhere; }
    .atur-jadwal-page .pill-hari { display:inline-flex; align-items:center; justify-content:center; width:calc(122 * var(--u)); max-width:100%; height:calc(35 * var(--u)); border-radius:calc(20 * var(--u)); background:#fee2e2; color:#000; font-size:calc(16 * var(--u)); font-weight:700; }
    .atur-jadwal-page .pill-hari.h-selasa { background:#dbe4ff; }
    .atur-jadwal-page .pill-hari.h-rabu { background:#fef3c7; }
    .atur-jadwal-page .pill-hari.h-kamis { background:#ddf7e7; }
    .atur-jadwal-page .pill-hari.h-jumat { background:#ffe6d5; }
    .atur-jadwal-page .pill-hari.h-sabtu { background:#e9ddfc; }
    .atur-jadwal-page .pill-hari.h-minggu { background:#ddeffc; }
    .atur-jadwal-page .aksi { display:flex; align-items:center; justify-content:center; gap:calc(10 * var(--u)); }
    .atur-jadwal-page .aksi form { display:flex; margin:0; }
    .atur-jadwal-page .btn-edit, .atur-jadwal-page .btn-hapus { display:flex; align-items:center; justify-content:center; width:calc(55 * var(--u)); height:calc(44 * var(--u)); padding:0; border:0; border-radius:calc(5 * var(--u)); cursor:pointer; }
    .atur-jadwal-page .btn-edit { background:#fef3c7; }
    .atur-jadwal-page .btn-hapus { background:#fee2e2; }
    .atur-jadwal-page .btn-edit svg { width:calc(25 * var(--u)); height:calc(30 * var(--u)); }
    .atur-jadwal-page .btn-hapus svg { width:calc(29 * var(--u)); height:calc(31 * var(--u)); }
    .atur-jadwal-page .table-jadwal td.kosong { padding:calc(24 * var(--u)); color:#6b7280; }
    .atur-jadwal-page .modal-time-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
    @media (max-width:1023.98px) {
        .atur-jadwal-page { --u:.85px; width:100%; margin:0; }
        .atur-jadwal-page .page-header { height:auto; margin:0 0 16px; }
        .atur-jadwal-page .info-kelas { flex-wrap:wrap; height:auto; gap:10px 0; padding:14px; }
        .atur-jadwal-page .info-kelas .nama { width:auto; flex:1; }
        .atur-jadwal-page .info-stat { width:50%; border-left:0; padding-left:8px; }
        .atur-jadwal-page .period-card { height:auto; padding:14px; }
        .atur-jadwal-page .period-card::after { display:none; }
        .atur-jadwal-page .period-title, .atur-jadwal-page .period-fields, .atur-jadwal-page .generate-controls .form-field, .atur-jadwal-page .generate-note, .atur-jadwal-page .btn-simpan, .atur-jadwal-page .btn-generate { position:static; }
        .atur-jadwal-page .period-fields { grid-template-columns:1fr 1fr; gap:10px; margin:10px 0; }
        .atur-jadwal-page .period-fields .form-field:nth-child(3) { margin:0; }
        .atur-jadwal-page .generate-controls { display:flex; flex-wrap:wrap; align-items:flex-end; gap:10px; }
        .atur-jadwal-page .generate-controls .form-field .form-control { margin:0; }
        .atur-jadwal-page .generate-note { order:5; width:100%; }
        .atur-jadwal-page .table-jadwal table { min-width:680px; }
    }
</style>

<div class="atur-jadwal-page">

    @if ($errors->any())
        <div class="page-alert alert-error">
            <ul class="validation-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="page-alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="page-alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="page-header">
        <a href="{{ url('/admin/jadwal') }}" class="back-button" aria-label="Kembali ke Kelola Jadwal">
            <svg class="ic" viewBox="436 165 34 30" fill="none" aria-hidden="true"><path d="M469 180H437M451 194L437 180L451 166" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" stroke="#0C6B53"/></svg>
        </a>
        <div>
            <h1 class="page-title">Jadwal Kelas {{ ucwords(strtolower($kelas->nama_kelas)) }}</h1>
            <p class="page-subtitle">Kelola data Jadwal TQA Darussalam</p>
        </div>
    </div>

    <div class="tab-bar">
        <div class="tabs">
            <a href="{{ url('/admin/jadwal/'.$kelas->id.'/atur') }}" class="tab-item {{ $tabAktif === 'pengaturan' ? 'aktif' : 'pasif' }}" @if ($tabAktif === 'pengaturan') aria-current="page" @endif>Pengaturan Jadwal</a>
            <a href="{{ $urlPertemuan }}" class="tab-item {{ $tabAktif === 'pertemuan' ? 'aktif' : 'pasif' }}" @if ($tabAktif === 'pertemuan') aria-current="page" @endif>Daftar Pertemuan ({{ $totalPertemuan }})</a>
        </div>
    </div>

    <div class="kartu info-kelas">
        <div class="ikon"><svg class="ic" viewBox="469.31 371.88 36.38 43.24" fill="none" aria-hidden="true"><path d="M484.692 373.263C484.888 373.103 485.118 372.987 485.365 372.926C485.612 372.865 485.869 372.859 486.118 372.909L503.306 376.347C503.695 376.425 504.046 376.635 504.298 376.942C504.549 377.249 504.687 377.634 504.688 378.031V408.958C504.687 409.356 504.549 409.74 504.298 410.048C504.046 410.355 503.695 410.565 503.306 410.643L486.118 414.08C485.869 414.13 485.612 414.124 485.365 414.062C485.118 414.001 484.889 413.885 484.692 413.724C484.495 413.563 484.337 413.361 484.228 413.131C484.119 412.901 484.063 412.65 484.062 412.396V374.594M494.375 393.493C494.375 393.037 494.194 392.6 493.872 392.278C493.549 391.955 493.112 391.774 492.656 391.774C492.2 391.774 491.763 391.955 491.441 392.278C491.119 392.6 490.938 393.037 490.938 393.493C490.938 393.949 491.119 394.386 491.441 394.708C491.763 395.031 492.2 395.212 492.656 395.212C493.112 395.212 493.549 395.031 493.872 394.708C494.194 394.386 494.375 393.949 494.375 393.493ZM480.625 376.313H472.031C471.575 376.313 471.138 376.494 470.816 376.816C470.494 377.138 470.312 377.575 470.312 378.031V408.958C470.312 409.414 470.494 409.851 470.816 410.174C471.138 410.496 471.575 410.677 472.031 410.677H480.625V376.313ZM484.692 373.263C484.495 373.425 484.336 373.628 484.227 373.858C484.119 374.088 484.062 374.339 484.062 374.594L484.692 373.263Z" fill="#0C6B53"/></svg></div>
        <div class="nama">
            <strong>{{ strtoupper($kelas->nama_kelas) }}</strong>
            <small>{{ $kelas->ruangan ?: '-' }}</small>
        </div>
        <div class="info-stat">
            <svg class="ic" viewBox="1038 385 32 25" fill="none" aria-hidden="true"><path d="M1048 397.5C1050.9 397.5 1053.25 394.928 1053.25 391.75C1053.25 388.572 1050.9 386 1048 386C1045.1 386 1042.75 388.572 1042.75 391.75C1042.75 394.928 1045.1 397.5 1048 397.5ZM1051.6 399.143H1051.21C1050.24 399.656 1049.15 399.964 1048 399.964C1046.85 399.964 1045.77 399.656 1044.79 399.143H1044.4C1041.42 399.143 1039 401.792 1039 405.057V406.536C1039 407.896 1040.01 409 1041.25 409H1054.75C1055.99 409 1057 407.896 1057 406.536V405.057C1057 401.792 1054.58 399.143 1051.6 399.143ZM1061.5 397.5C1063.98 397.5 1066 395.292 1066 392.571C1066 389.85 1063.98 387.643 1061.5 387.643C1059.02 387.643 1057 389.85 1057 392.571C1057 395.292 1059.02 397.5 1061.5 397.5ZM1063.75 399.143H1063.57C1062.92 399.389 1062.23 399.554 1061.5 399.554C1060.77 399.554 1060.08 399.389 1059.43 399.143H1059.25C1058.29 399.143 1057.41 399.446 1056.64 399.933C1057.78 401.284 1058.5 403.075 1058.5 405.057V407.029C1058.5 407.142 1058.48 407.249 1058.47 407.357H1066.75C1067.99 407.357 1069 406.253 1069 404.893C1069 401.715 1066.65 399.143 1063.75 399.143Z" fill="black"/></svg>
            <div><small>Kapasitas</small><strong>{{ $kelas->kapasitas ?: '-' }}</strong></div>
        </div>
        <div class="info-stat">
            <svg class="ic" viewBox="1236.62 380.42 23.76 26.17" fill="none" aria-hidden="true"><path d="M1248.5 381.417C1246.9 381.417 1245.36 382.053 1244.23 383.186C1243.09 384.319 1242.46 385.856 1242.46 387.458C1242.46 389.061 1243.09 390.597 1244.23 391.73C1245.36 392.863 1246.9 393.5 1248.5 393.5C1250.1 393.5 1251.64 392.863 1252.77 391.73C1253.91 390.597 1254.54 389.061 1254.54 387.458C1254.54 385.856 1253.91 384.319 1252.77 383.186C1251.64 382.053 1250.1 381.417 1248.5 381.417ZM1238.83 405.583H1258.17C1258.83 405.583 1259.38 405.04 1259.38 404.375V403.167C1259.38 398.502 1255.58 394.708 1250.92 394.708H1246.08C1241.42 394.708 1237.62 398.502 1237.62 403.167V404.375C1237.62 405.04 1238.17 405.583 1238.83 405.583Z" fill="black"/></svg>
            <div><small>Jumlah Santri</small><strong>{{ $jumlahSantri }}</strong></div>
        </div>
    </div>

    <div class="kartu period-card">
        <h2 class="period-title">Periode Pembelajaran</h2>
        <form id="formGenerate" class="period-form" action="{{ url('/admin/jadwal/'.$kelas->id.'/generate-pertemuan') }}" method="POST" onsubmit="return confirm('Generate jadwal pertemuan?')">
            @csrf
            <div class="period-layout">
                <div class="period-fields">
                    <div class="form-field">
                        <label for="tgl_mulai"><span style="color:#dc2626">*</span>Tanggal Mulai</label>
                        <input type="date" id="tgl_mulai" name="tgl_mulai" class="form-control" required>
                    </div>
                    <div class="form-field">
                        <label for="tgl_selesai">Tanggal Selesai</label>
                        <input type="date" id="tgl_selesai" name="tgl_selesai" class="form-control" required>
                    </div>
                    <div class="form-field">
                        <label for="jam_mulai">Jam Mulai</label>
                        <input type="time" id="jam_mulai" class="form-control">
                    </div>
                    <div class="form-field">
                        <label for="jam_selesai">Jam Selesai</label>
                        <input type="time" id="jam_selesai" class="form-control">
                    </div>
                </div>
                <div class="generate-controls">
                    <div class="form-field">
                        <label for="jumlah_pertemuan">Jumlah Pertemuan</label>
                        <input type="number" id="jumlah_pertemuan" name="jumlah_pertemuan" min="1" value="{{ old('jumlah_pertemuan', 16) }}" class="form-control" required>
                    </div>
                    <button type="submit" class="btn-generate"><svg class="ic" viewBox="1223.25 573.25 24.5 24.5" fill="none" aria-hidden="true"><path d="M1231.7 581.562H1226.64C1226.34 581.562 1226.06 581.444 1225.85 581.233C1225.63 581.022 1225.52 580.736 1225.52 580.438V575.375C1225.52 575.077 1225.63 574.79 1225.85 574.58C1226.06 574.369 1226.34 574.25 1226.64 574.25C1226.94 574.25 1227.23 574.369 1227.44 574.58C1227.65 574.79 1227.77 575.077 1227.77 575.375V579.312H1231.7C1232 579.312 1232.29 579.431 1232.5 579.642C1232.71 579.853 1232.83 580.139 1232.83 580.438C1232.83 580.736 1232.71 581.022 1232.5 581.233C1232.29 581.444 1232 581.562 1231.7 581.562Z" fill="white"/><path d="M1245.62 586.625C1245.33 586.625 1245.04 586.507 1244.83 586.296C1244.62 586.085 1244.5 585.798 1244.5 585.5C1244.5 583.52 1243.85 581.594 1242.64 580.023C1241.44 578.451 1239.75 577.321 1237.83 576.808C1235.92 576.296 1233.89 576.429 1232.06 577.187C1230.23 577.945 1228.7 579.286 1227.71 581.001C1227.57 581.259 1227.32 581.448 1227.03 581.525C1226.74 581.601 1226.44 581.561 1226.18 581.411C1225.92 581.262 1225.73 581.016 1225.65 580.728C1225.58 580.439 1225.62 580.132 1225.77 579.874C1227.01 577.73 1228.92 576.054 1231.2 575.107C1233.49 574.16 1236.03 573.994 1238.42 574.635C1240.81 575.276 1242.92 576.689 1244.43 578.653C1245.93 580.618 1246.75 583.024 1246.75 585.5C1246.75 585.798 1246.63 586.085 1246.42 586.296C1246.21 586.507 1245.92 586.625 1245.62 586.625ZM1244.36 596.75C1244.06 596.75 1243.77 596.632 1243.56 596.421C1243.35 596.21 1243.23 595.923 1243.23 595.625V591.688H1239.3C1239 591.688 1238.71 591.569 1238.5 591.358C1238.29 591.147 1238.17 590.861 1238.17 590.563C1238.17 590.264 1238.29 589.978 1238.5 589.767C1238.71 589.556 1239 589.438 1239.3 589.438H1244.36C1244.66 589.438 1244.94 589.556 1245.15 589.767C1245.37 589.978 1245.48 590.264 1245.48 590.563V595.625C1245.48 595.923 1245.37 596.21 1245.15 596.421C1244.94 596.632 1244.66 596.75 1244.36 596.75Z" fill="white"/><path d="M1235.5 596.75C1232.52 596.747 1229.66 595.561 1227.55 593.452C1225.44 591.343 1224.25 588.483 1224.25 585.5C1224.25 585.202 1224.37 584.915 1224.58 584.705C1224.79 584.494 1225.08 584.375 1225.38 584.375C1225.67 584.375 1225.96 584.494 1226.17 584.705C1226.38 584.915 1226.5 585.202 1226.5 585.5C1226.5 587.481 1227.15 589.406 1228.36 590.978C1229.56 592.549 1231.25 593.679 1233.17 594.192C1235.08 594.704 1237.11 594.571 1238.94 593.813C1240.77 593.055 1242.3 591.714 1243.28 589.999C1243.36 589.871 1243.46 589.759 1243.57 589.669C1243.69 589.579 1243.83 589.514 1243.97 589.475C1244.11 589.437 1244.26 589.428 1244.41 589.447C1244.55 589.467 1244.69 589.515 1244.82 589.589C1244.95 589.663 1245.06 589.761 1245.15 589.879C1245.24 589.996 1245.31 590.13 1245.35 590.273C1245.38 590.415 1245.39 590.564 1245.37 590.711C1245.35 590.857 1245.31 590.998 1245.23 591.126C1244.24 592.832 1242.82 594.249 1241.12 595.236C1239.41 596.223 1237.47 596.745 1235.5 596.75Z" fill="white"/></svg> Generate Jadwal</button>
                    <button type="button" class="btn-simpan"><svg class="ic" viewBox="1078.62 569.63 29.75 29.75" fill="none" aria-hidden="true"><path d="M1085.79 598.375H1101.21C1102.84 598.375 1104.41 597.725 1105.57 596.569C1106.73 595.412 1107.37 593.844 1107.37 592.208V577.43C1107.37 577.021 1107.21 576.629 1106.92 576.34L1101.66 571.077C1101.37 570.788 1100.98 570.625 1100.57 570.625H1085.79C1084.16 570.625 1082.59 571.275 1081.43 572.431C1080.27 573.588 1079.62 575.156 1079.62 576.792V592.208C1079.62 593.844 1080.27 595.412 1081.43 596.569C1082.59 597.725 1084.16 598.375 1085.79 598.375Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/><path d="M1101.21 598.375V587.583C1101.21 587.174 1101.05 586.782 1100.76 586.493C1100.47 586.204 1100.08 586.042 1099.67 586.042H1087.33C1086.92 586.042 1086.53 586.204 1086.24 586.493C1085.95 586.782 1085.79 587.174 1085.79 587.583V598.375M1088.88 570.625H1098.13V575.25C1098.13 575.659 1097.96 576.051 1097.67 576.34C1097.38 576.629 1096.99 576.792 1096.58 576.792H1090.42C1090.01 576.792 1089.62 576.629 1089.33 576.34C1089.04 576.051 1088.88 575.659 1088.88 575.25V570.625Z" stroke-width="2" stroke="#465362"/><path d="M1091.96 592.208H1095.04" stroke-width="2" stroke-linecap="round" stroke="#465362"/></svg> Simpan</button>
                    <p class="generate-note" id="generate-note">*Sistem akan membuat pertemuan otomatis.</p>
                </div>
            </div>
        </form>
    </div>

    <div class="kartu table-jadwal">
        <div class="judul">
            <h6>Jadwal Pembelajaran</h6>
            <button type="button" class="btn-tambah" id="btnTambah" data-bs-toggle="modal" data-bs-target="#tambahJadwalModal">+ Tambah Jadwal</button>
        </div>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru Pengajar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwals as $j)
                        <tr>
                            <td><span class="pill-hari h-{{ strtolower($j->hari) }}">{{ strtoupper($j->hari) }}</span></td>
                            <td>{{ $jam($j->waktu_mulai) }} - {{ $jam($j->waktu_selesai) }}</td>
                            <td>{{ $j->mata_pelajaran }}</td>
                            <td>{{ $j->guru }}</td>
                            <td>
                                <div class="aksi">
                                    <button type="button" class="btn-edit edit-jadwal-btn" title="Ubah"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editJadwalModal"
                                        data-id="{{ $j->id }}"
                                        data-hari="{{ $j->hari }}"
                                        data-mulai="{{ substr($j->waktu_mulai, 0, 5) }}"
                                        data-selesai="{{ substr($j->waktu_selesai, 0, 5) }}"
                                        data-mapel="{{ $j->mata_pelajaran }}"
                                        data-guru="{{ $j->guru }}">
                                        <svg class="ic" viewBox="1273 848 24.67 30.33" fill="none" aria-hidden="true"><path d="M1275.42 874.5H1295.25C1295.63 874.5 1295.99 874.649 1296.25 874.915C1296.52 875.181 1296.67 875.541 1296.67 875.917C1296.67 876.292 1296.52 876.653 1296.25 876.918C1295.99 877.184 1295.63 877.333 1295.25 877.333H1275.42C1275.04 877.333 1274.68 877.184 1274.41 876.918C1274.15 876.653 1274 876.292 1274 875.917C1274 875.541 1274.15 875.181 1274.41 874.915C1274.68 874.649 1275.04 874.5 1275.42 874.5ZM1274 867.417L1288.17 853.25L1292.42 857.5L1278.25 871.667H1274V867.417ZM1289.58 851.833L1292.42 849L1296.67 853.25L1293.83 856.085L1289.58 851.833Z" fill-rule="evenodd" clip-rule="evenodd" fill="#FACC16"/></svg>
                                    </button>
                                    <form action="{{ $urlDestroy }}/{{ $j->id }}" method="POST"
                                          onsubmit="return confirm('Hapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-hapus" title="Hapus"><svg class="ic" viewBox="1335.09 850.06 28.82 30.88" fill="none" aria-hidden="true"><path d="M1346.92 855.703V856.219H1352.08V855.703C1352.08 855.019 1351.81 854.364 1351.32 853.88C1350.84 853.397 1350.18 853.125 1349.5 853.125C1348.82 853.125 1348.16 853.397 1347.68 853.88C1347.19 854.364 1346.92 855.019 1346.92 855.703ZM1344.86 856.219V855.703C1344.86 854.472 1345.35 853.292 1346.22 852.422C1347.09 851.551 1348.27 851.062 1349.5 851.062C1350.73 851.062 1351.91 851.551 1352.78 852.422C1353.65 853.292 1354.14 854.472 1354.14 855.703V856.219H1361.88C1362.15 856.219 1362.41 856.327 1362.6 856.521C1362.8 856.714 1362.91 856.976 1362.91 857.25C1362.91 857.524 1362.8 857.786 1362.6 857.979C1362.41 858.173 1362.15 858.281 1361.88 858.281H1360.32L1358.37 875.367C1358.22 876.625 1357.62 877.787 1356.68 878.63C1355.73 879.473 1354.51 879.938 1353.24 879.938H1345.76C1344.49 879.938 1343.27 879.473 1342.32 878.63C1341.38 877.787 1340.78 876.625 1340.63 875.367L1338.68 858.281H1337.12C1336.85 858.281 1336.59 858.173 1336.4 857.979C1336.2 857.786 1336.09 857.524 1336.09 857.25C1336.09 856.976 1336.2 856.714 1336.4 856.521C1336.59 856.327 1336.85 856.219 1337.12 856.219H1344.86ZM1347.44 862.922C1347.44 862.648 1347.33 862.386 1347.14 862.193C1346.94 861.999 1346.68 861.891 1346.41 861.891C1346.13 861.891 1345.87 861.999 1345.68 862.193C1345.48 862.386 1345.38 862.648 1345.38 862.922V873.234C1345.38 873.508 1345.48 873.77 1345.68 873.964C1345.87 874.157 1346.13 874.266 1346.41 874.266C1346.68 874.266 1346.94 874.157 1347.14 873.964C1347.33 873.77 1347.44 873.508 1347.44 873.234V862.922ZM1352.59 861.891C1352.32 861.891 1352.06 861.999 1351.86 862.193C1351.67 862.386 1351.56 862.648 1351.56 862.922V873.234C1351.56 873.508 1351.67 873.77 1351.86 873.964C1352.06 874.157 1352.32 874.266 1352.59 874.266C1352.87 874.266 1353.13 874.157 1353.32 873.964C1353.52 873.77 1353.62 873.508 1353.62 873.234V862.922C1353.62 862.648 1353.52 862.386 1353.32 862.193C1353.13 861.999 1352.87 861.891 1352.59 861.891Z" fill="#A51F23"/></svg></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="kosong">Belum ada jadwal. Klik "Tambah Jadwal" untuk mulai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

<!-- MODAL TAMBAH JADWAL -->
<div class="modal fade" id="tambahJadwalModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Jadwal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ url('/admin/jadwal') }}" method="POST">
          @csrf
          <input type="hidden" name="kelas" value="{{ $kelas->nama_kelas }}">
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label">Mata Pelajaran</label>
                  <select name="mata_pelajaran" class="form-select" required>
                      @foreach($mapels as $mapel)
                        <option value="{{ $mapel->nama }}">{{ ucfirst($mapel->nama) }}</option>
                      @endforeach
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Guru Pengajar</label>
                  <select name="guru" class="form-select" required>
                      @foreach($gurus as $guru)
                          <option value="{{ $guru->name }}">{{ $guru->name }}</option>
                      @endforeach
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Hari</label>
                  <select name="hari" class="form-select" required>
                      <option value="Senin">Senin</option>
                      <option value="Selasa">Selasa</option>
                      <option value="Rabu">Rabu</option>
                      <option value="Kamis">Kamis</option>
                      <option value="Jumat">Jumat</option>
                      <option value="Sabtu">Sabtu</option>
                      <option value="Minggu">Minggu</option>
                  </select>
              </div>
              <div class="modal-time-grid">
                  <div class="mb-3">
                      <label class="form-label">Jam Mulai</label>
                      <input type="time" name="waktu_mulai" class="form-control" required>
                  </div>
                  <div class="mb-3">
                      <label class="form-label">Jam Selesai</label>
                      <input type="time" name="waktu_selesai" class="form-control" required>
                  </div>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success" style="background-color: #0b6b4f;">Simpan</button>
          </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL EDIT JADWAL -->
<div class="modal fade" id="editJadwalModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Jadwal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formEditJadwal" method="POST">
          @csrf
          @method('PUT')
          <input type="hidden" name="kelas" id="edit_kelas" value="">
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label">Mata Pelajaran</label>
                  <select name="mata_pelajaran" id="edit_mata_pelajaran" class="form-select" required>
                      @foreach($mapels as $mapel)
                          <option value="{{ $mapel->nama }}">{{ $mapel->nama }}</option>
                      @endforeach
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Guru Pengajar</label>
                  <select name="guru" id="edit_guru" class="form-select" required>
                      @foreach($gurus as $guru)
                          <option value="{{ $guru->name }}">{{ $guru->name }}</option>
                      @endforeach
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Hari</label>
                  <select name="hari" id="edit_hari" class="form-select" required>
                      <option value="Senin">Senin</option>
                      <option value="Selasa">Selasa</option>
                      <option value="Rabu">Rabu</option>
                      <option value="Kamis">Kamis</option>
                      <option value="Jumat">Jumat</option>
                      <option value="Sabtu">Sabtu</option>
                      <option value="Minggu">Minggu</option>
                  </select>
              </div>
              <div class="modal-time-grid">
                  <div class="mb-3">
                      <label class="form-label">Jam Mulai</label>
                      <input type="time" name="waktu_mulai" id="edit_waktu_mulai" class="form-control" required>
                  </div>
                  <div class="mb-3">
                      <label class="form-label">Jam Selesai</label>
                      <input type="time" name="waktu_selesai" id="edit_waktu_selesai" class="form-control" required>
                  </div>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success" style="background-color: #0b6b4f;">Update Jadwal</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const editButtons = document.querySelectorAll('.edit-jadwal-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const mapel = this.getAttribute('data-mapel');
            const guru = this.getAttribute('data-guru');
            const hari = this.getAttribute('data-hari');
            const mulai = this.getAttribute('data-mulai');
            const selesai = this.getAttribute('data-selesai');

            document.getElementById('formEditJadwal').action = '/admin/jadwal/' + id;
            document.getElementById('edit_mata_pelajaran').value = mapel;
            document.getElementById('edit_guru').value = guru;
            document.getElementById('edit_hari').value = hari;
            document.getElementById('edit_waktu_mulai').value = mulai;
            document.getElementById('edit_waktu_selesai').value = selesai;
        });
    });

    document.getElementById('btnSimpanPeriode')?.addEventListener('click', function () {
        document.getElementById('formGenerate').submit();
    });
});

['mulai', 'selesai'].forEach(function (jenis) {
    const el = document.getElementById('jam_' + jenis);
    if (el) {
        el.addEventListener('input', function () {
            const tujuan = document.querySelector('input[name="waktu_' + jenis + '"]:not([id])');
            if (tujuan) tujuan.value = this.value;
        });
    }
});
</script>
</div>
@endsection