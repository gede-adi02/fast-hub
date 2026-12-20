@php
    use App\Enums\AnnouncementStatus;
    use App\Enums\AspirationStatus;
    use App\Enums\EventStatus;
    use App\Enums\MemberStatus;
    use App\Enums\RegistrationStatus;

    $classes = match ($status) {
        RegistrationStatus::PENDING,
        AspirationStatus::PENDING,
        AnnouncementStatus::DRAFT => 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-900/60 dark:bg-amber-950/60 dark:text-amber-300',

        RegistrationStatus::CONFIRMED,
        AspirationStatus::RESOLVED,
        MemberStatus::ACTIVE,
        AnnouncementStatus::PUBLISHED,
        EventStatus::PUBLISHED => 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900/60 dark:bg-emerald-950/60 dark:text-emerald-300',

        AspirationStatus::IN_REVIEW => 'border-sky-200 bg-sky-50 text-sky-800 dark:border-sky-900/60 dark:bg-sky-950/60 dark:text-sky-300',

        RegistrationStatus::REJECTED => 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900/60 dark:bg-rose-950/60 dark:text-rose-300',

        default => 'border-line bg-subtle text-muted',
    };
@endphp

<span class="inline-flex items-center rounded border px-2 py-0.5 text-xs font-medium whitespace-nowrap {{ $classes }}">
    {{ $status->label() }}
</span>