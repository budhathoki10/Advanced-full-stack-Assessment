@props(['align' => 'left'])

<td {{ $attributes->class(['h-14 border-b border-line px-4 align-middle text-ink-2', 'text-right tabular' => $align === 'right']) }}>{{ $slot }}</td>
