<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>CV</title>
    <style>
        @page { margin: 26px 34px; }

        :root {
            --ink: #0f172a;          /* slate-900 */
            --heading: #1e293b;      /* dark navy */
            --body: #475569;         /* slate gray */
            --muted: #64748b;        /* slate-500 */
            --line: #e2e8f0;         /* slate-200 */
            --accent: #1e293b;       /* dark navy */
            --pill-bg: #f1f5f9;      /* slate-100 */
            --link: #1d4ed8;         /* blue-700 */
        }

        html, body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            line-height: 1.5;
            color: var(--body);
        }

        a { color: var(--link); text-decoration: underline; }
        .muted { color: var(--muted); }

        .page {
            width: 100%;
        }

        .header {
            padding-bottom: 12px;
            margin-bottom: 16px;
            border-bottom: 1px solid var(--line);
        }

        .name {
            font-size: 26px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: 0.2px;
            color: var(--heading);
        }

        .title {
            margin-top: 4px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--ink);
        }

        .contact-bar {
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px solid var(--line);
            font-size: 10px;
            color: var(--muted);
            word-spacing: 0;
        }
        .contact-bar .sep { color: #cbd5e1; padding: 0 6px; }
        .contact-bar .item { display: inline; }

        .section {
            margin-top: 16px;
            padding-top: 2px;
            border-top: 1px solid var(--line);
        }

        .section-inner {
            border-left: 3px solid var(--accent);
            padding-left: 10px;
            margin-top: 10px;
        }

        .section h2 {
            margin: 0 0 8px 0;
            font-size: 11px;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            color: var(--heading);
        }

        .item {
            margin-bottom: 12px;
        }

        .item-title {
            font-weight: 700;
            color: var(--ink);
        }

        .item-sub {
            color: var(--muted);
            font-size: 10px;
            margin-top: 2px;
        }

        .bullets {
            margin: 6px 0 0 0;
            padding: 0;
            list-style: none;
        }

        .bullets li {
            margin: 3px 0;
            padding-left: 12px;
            position: relative;
        }

        .bullets li:before {
            content: "■";
            position: absolute;
            left: 0;
            top: 0;
            font-size: 7px;
            line-height: 1.9;
            color: var(--accent);
        }

        .pill {
            display: inline-block;
            background: var(--pill-bg);
            border: 0;
            border-radius: 9999px;
            padding: 4px 9px;
            margin: 0 6px 6px 0;
            font-size: 10px;
            color: var(--ink);
        }

        .block {
            margin-top: 6px;
        }
    </style>
</head>
<body>
@php
    $data = is_array($data ?? null) ? $data : [];

    $s1 = is_array($data['step_1'] ?? null) ? $data['step_1'] : (is_array($step1 ?? null) ? $step1 : []);
    $s2 = is_array($data['step_2'] ?? null) ? $data['step_2'] : (is_array($step2 ?? null) ? $step2 : []);
    $s3 = is_array($data['step_3'] ?? null) ? $data['step_3'] : (is_array($step3 ?? null) ? $step3 : []);

    $s3Items = is_array(($s3['items'] ?? null)) ? $s3['items'] : [];
@endphp

<div class="page">
    <div class="header">
        <div class="name">{{ $s1['name'] ?? 'Your Name' }}</div>
        @if(!empty($s1['job_title']))
            <div class="title">{{ $s1['job_title'] }}</div>
        @endif

        <div class="contact-bar">
            @php
                $contactParts = [];
                if (!empty($s1['email'])) { $contactParts[] = ['text' => $s1['email'], 'href' => 'mailto:'.$s1['email']]; }
                if (!empty($s1['phone'])) { $contactParts[] = ['text' => $s1['phone'], 'href' => null]; }
                if (!empty($s1['location'])) { $contactParts[] = ['text' => $s1['location'], 'href' => null]; }
                if (!empty($s1['github'])) { $contactParts[] = ['text' => $s1['github'], 'href' => $s1['github']]; }
                if (!empty($s1['linkedin'])) { $contactParts[] = ['text' => $s1['linkedin'], 'href' => $s1['linkedin']]; }
            @endphp

            @foreach($contactParts as $i => $part)
                <span class="item">
                    @if(!empty($part['href']))
                        <a href="{{ $part['href'] }}">{{ $part['text'] }}</a>
                    @else
                        {{ $part['text'] }}
                    @endif
                </span>
                @if($i < count($contactParts) - 1)
                    <span class="sep">|</span>
                @endif
            @endforeach
        </div>
    </div>

<div class="section">
    <h2>Work Experience</h2>
    <div class="section-inner">
        @if(($s2['skip'] ?? false) === true)
            <div class="muted">Skipped</div>
        @else
            @foreach(($s2['items'] ?? []) as $exp)
                <div class="item">
                    <div class="item-title">
                        {{ $exp['role'] ?? '' }}
                        @if(!empty($exp['company']))
                            — {{ $exp['company'] }}
                        @endif
                    </div>
                    <div class="item-sub">
                        {{ $exp['from'] ?? '' }} — {{ ($exp['is_current'] ?? false) ? 'Present' : ($exp['to'] ?? '') }}
                    </div>
                    @if(!empty($exp['description']))
                        @php
                            $lines = preg_split("/\r\n|\n|\r/", (string)$exp['description']);
                            $lines = array_values(array_filter(array_map('trim', $lines)));
                        @endphp
                        @if(count($lines) > 1)
                            <ul class="bullets">
                                @foreach($lines as $line)
                                    <li>{{ $line }}</li>
                                @endforeach
                            </ul>
                        @else
                            <div class="block">{{ $exp['description'] }}</div>
                        @endif
                    @endif
                </div>
            @endforeach
            @if(empty($s2['items'] ?? []))
                <div class="muted">No entries yet.</div>
            @endif
        @endif
    </div>
</div>

<div class="section">
    <h2>Skills</h2>
    <div class="section-inner">
        @foreach(($s3Items['skills'] ?? []) as $skill)
            <span class="pill">{{ $skill }}</span>
        @endforeach
        @if(empty($s3Items['skills'] ?? []))
            <div class="muted">No entries yet.</div>
        @endif
    </div>
</div>

<div class="section">
    <h2>Courses</h2>
    <div class="section-inner">
        @if(!empty($s3Items['courses'] ?? []))
            <ul class="bullets">
                @foreach(($s3Items['courses'] ?? []) as $course)
                    <li>{{ $course }}</li>
                @endforeach
            </ul>
        @else
            <div class="muted">No entries yet.</div>
        @endif
    </div>
</div>

<div class="section">
    <h2>Languages</h2>
    <div class="section-inner">
        @if(!empty($s3Items['languages'] ?? []))
            <ul class="bullets">
                @foreach(($s3Items['languages'] ?? []) as $lang)
                    <li>{{ $lang }}</li>
                @endforeach
            </ul>
        @else
            <div class="muted">No entries yet.</div>
        @endif
    </div>
</div>

<div class="section">
    <h2>Projects</h2>
    <div class="section-inner">
        @foreach(($s3Items['projects'] ?? []) as $proj)
            <div class="item">
                <div class="item-title">
                    {{ $proj['name'] ?? '' }}
                    @if(!empty($proj['url']))
                        <span class="muted">
                            (
                            <a href="{{ $proj['url'] }}">{{ $proj['url'] }}</a>
                            )
                        </span>
                    @endif
                </div>
                @if(!empty($proj['description']))
                    <div class="block">{{ $proj['description'] }}</div>
                @endif
            </div>
        @endforeach
        @if(empty($s3Items['projects'] ?? []))
            <div class="muted">No entries yet.</div>
        @endif
    </div>
</div>

</div>
</body>
</html>

