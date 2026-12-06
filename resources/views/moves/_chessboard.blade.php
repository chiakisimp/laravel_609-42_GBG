
@php
    $selectedSrc = (string) old('src_square_id', $move->src_square_id ?? '');
    $selectedDst = (string) old('dst_square_id', $move->dst_square_id ?? '');
    $letters = ['a', 'b', 'c', 'd', 'e', 'f', 'g', 'h'];
@endphp

<style>
    .chessboard {
        display: grid;
        grid-template-columns: repeat(8, 1fr);
        width: 100%;
        max-width: 440px;
        aspect-ratio: 1;
        border: 3px solid #343a40;
        margin: 0 auto;
    }

    .chess-square {
        border: none;
        border-radius: 0;
        aspect-ratio: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(12px, 3vw, 22px);
        font-weight: 600;
        cursor: pointer;
        position: relative;
        padding: 0;
    }

    .chess-square.light {
        background: #f0d9b5;
        color: #333;
    }

    .chess-square.dark {
        background: #b58863;
        color: white;
    }

    .chess-square:hover {
        filter: brightness(1.15);
    }

    .chess-square.selected-src {
        background: #198754 !important;
        color: white;
        box-shadow: inset 0 0 0 4px #0f5132;
    }

    .chess-square.selected-dst {
        background: #0d6efd !important;
        color: white;
        box-shadow: inset 0 0 0 4px #084298;
    }

    .chess-square:focus-visible {
        outline: 3px solid #ffc107;
        outline-offset: -3px;
        z-index: 1;
    }
</style>

<div class="mb-3">
    <label class="form-label fw-semibold">Шахматная доска</label>

    <div class="chessboard" id="moveChessboard">
        @foreach(range(8, 1) as $digit)
            @foreach($letters as $fileIndex => $letter)
                @php
                    $square = $squares->first(
                        fn($item) =>
                            strtolower(trim($item->letter)) === $letter &&
                            (int) trim($item->digit) === $digit
                    );
                @endphp

                @if($square)
                    <button
                        type="button"
                        class="chess-square {{ ($fileIndex + $digit) % 2 === 1 ? 'dark' : 'light' }}"
                        data-square-id="{{ $square->id }}"
                        data-coordinate="{{ $letter }}{{ $digit }}"
                        aria-label="Клетка {{ $letter }}{{ $digit }}"
                    >
                        {{ $letter }}{{ $digit }}
                    </button>
                @else
                    <div class="chess-square {{ ($fileIndex + $digit) % 2 === 1 ? 'dark' : 'light' }}"></div>
                @endif
            @endforeach
        @endforeach
    </div>
</div>

<input
    type="hidden"
    name="src_square_id"
    id="src_square_id"
    value="{{ $selectedSrc }}"
>

<input
    type="hidden"
    name="dst_square_id"
    id="dst_square_id"
    value="{{ $selectedDst }}"
>

<div class="row g-2 mb-3">
    <div class="col-md-6">
        <div class="border rounded p-3">
            <small class="text-muted">Начальная клетка</small>
            <div class="fw-bold" id="srcSquareLabel">Не выбрана</div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="border rounded p-3">
            <small class="text-muted">Конечная клетка</small>
            <div class="fw-bold" id="dstSquareLabel">Не выбрана</div>
        </div>
    </div>
</div>

<div class="text-muted small mb-3" id="boardInstruction">
    Выберите начальную клетку, затем конечную.
</div>

@error('src_square_id')
<div class="text-danger small mb-2">{{ $message }}</div>
@enderror

@error('dst_square_id')
<div class="text-danger small mb-2">{{ $message }}</div>
@enderror

<script>
    (function () {
        const board = document.getElementById('moveChessboard');

        if (!board || board.dataset.initialized === 'true') {
            return;
        }

        board.dataset.initialized = 'true';

        const form = board.closest('form');

        if (!form) {
            console.error('Шахматная доска не находится внутри формы.');
            return;
        }

        const srcInput = form.querySelector('[name="src_square_id"]');
        const dstInput = form.querySelector('[name="dst_square_id"]');

        const srcLabel = document.getElementById('srcSquareLabel');
        const dstLabel = document.getElementById('dstSquareLabel');
        const instruction = document.getElementById('boardInstruction');

        if (!srcInput || !dstInput) {
            console.error('Не найдены скрытые поля выбора клеток.');
            return;
        }

        function updateBoard() {
            const cells = board.querySelectorAll('button.chess-square');

            cells.forEach(function (cell) {
                cell.classList.remove('selected-src', 'selected-dst');

                if (cell.dataset.squareId === srcInput.value) {
                    cell.classList.add('selected-src');
                }

                if (cell.dataset.squareId === dstInput.value) {
                    cell.classList.add('selected-dst');
                }
            });

            const srcCell = Array.from(cells).find(
                cell => cell.dataset.squareId === srcInput.value
            );

            const dstCell = Array.from(cells).find(
                cell => cell.dataset.squareId === dstInput.value
            );

            srcLabel.textContent = srcCell
                ? srcCell.dataset.coordinate
                : 'Не выбрана';

            dstLabel.textContent = dstCell
                ? dstCell.dataset.coordinate
                : 'Не выбрана';

            if (!srcInput.value) {
                instruction.textContent = 'Выберите начальную клетку.';
            } else if (!dstInput.value) {
                instruction.textContent = 'Теперь выберите конечную клетку.';
            } else {
                instruction.textContent = 'Обе клетки выбраны.';
            }
        }

        board.addEventListener('click', function (event) {
            const cell = event.target.closest('button.chess-square');

            if (!cell || !board.contains(cell)) {
                return;
            }

            const squareId = cell.dataset.squareId;

            if (!srcInput.value || dstInput.value) {
                srcInput.value = squareId;
                dstInput.value = '';
            } else if (srcInput.value === squareId) {
                srcInput.value = '';
                dstInput.value = '';
            } else {
                dstInput.value = squareId;
            }

            updateBoard();
        });

        updateBoard();
    })();
</script>
