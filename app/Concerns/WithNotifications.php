<?php

namespace App\Concerns;

trait WithNotifications
{
    // ──────────────────────────────────────────────
    // Toast
    // ──────────────────────────────────────────────

    public function toast(string $variant, string $message, array $options = []): void
    {
        $this->dispatch('toast', [
            'variant' => $variant,
            'message' => $message,
            'heading' => $options['heading'] ?? null,
            'position' => $options['position'] ?? 'top-right',
            'duration' => $options['duration'] ?? 3000,
            'icon' => $options['icon'] ?? true,
        ]);
    }

    public function toastSuccess(string $message, array $options = []): void
    {
        $this->toast('success', $message, $options);
    }

    public function toastDanger(string $message, array $options = []): void
    {
        $this->toast('danger', $message, $options);
    }

    public function toastError(string $message, array $options = []): void
    {
        $this->toast('danger', $message, $options);
    }

    public function toastWarning(string $message, array $options = []): void
    {
        $this->toast('warning', $message, $options);
    }

    public function toastInfo(string $message, array $options = []): void
    {
        $this->toast('info', $message, $options);
    }

    public function toastPrimary(string $message, array $options = []): void
    {
        $this->toast('primary', $message, $options);
    }

    // ──────────────────────────────────────────────
    // Confirm
    // ──────────────────────────────────────────────

    public function confirm(array $options): void
    {
        $this->dispatch('confirm', [
            'title' => $options['title'] ?? null,
            'message' => $options['message'] ?? '',
            'closeText' => $options['closeText'] ?? 'Cancel',
            'confirmText' => $options['confirmText'] ?? 'Confirm',
            'confirmVariant' => $options['confirmVariant'] ?? 'danger',
            'action' => $options['action'] ?? 'delete',
            'params' => $options['params'] ?? [],
        ]);
    }

    public function confirmPrimary(array $options): void
    {
        $this->confirm(array_merge($options, ['confirmVariant' => 'primary']));
    }

    public function confirmDanger(array $options): void
    {
        $this->confirm(array_merge($options, ['confirmVariant' => 'danger']));
    }

    public function confirmSuccess(array $options): void
    {
        $this->confirm(array_merge($options, ['confirmVariant' => 'success']));
    }

    public function confirmWarning(array $options): void
    {
        $this->confirm(array_merge($options, ['confirmVariant' => 'warning']));
    }

    public function confirmInfo(array $options): void
    {
        $this->confirm(array_merge($options, ['confirmVariant' => 'info']));
    }
}
