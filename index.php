<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Интерактивная сетка</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f0f0f0;
        }
        .grid {
            display: grid;
            gap: 2px;
            margin-bottom: 20px;
        }
        .cell {
            width: 50px;
            height: 50px;
            border: 2px solid red;
            background-color: white;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .controls {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        input {
            margin: 5px;
            padding: 5px;
        }
        button {
            padding: 10px 20px;
            margin: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="controls">
        <label>Количество строк: <input type="number" id="rowsInput" min="1" max="20" value="10"></label>
        <label>Количество столбцов: <input type="number" id="colsInput" min="1" max="20" value="10"></label>
        <button id="createBtn">Создать сетку</button>
    </div>
    <div class="grid" id="grid"></div>

    <script>
        function createGrid(rows, cols) {
            const grid = document.getElementById('grid');
            grid.innerHTML = '';
            grid.style.gridTemplateColumns = `repeat(${cols}, 50px)`;
            grid.style.gridTemplateRows = `repeat(${rows}, 50px)`;

            for (let i = 0; i < rows; i++) {
                for (let j = 0; j < cols; j++) {
                    const cell = document.createElement('div');
                    cell.classList.add('cell');
                    cell.addEventListener('click', () => {
                        const randomColor = '#' + Math.floor(Math.random()*16777215).toString(16);
                        cell.style.backgroundColor = randomColor;
                    });
                    grid.appendChild(cell);
                }
            }
        }

        document.getElementById('createBtn').addEventListener('click', () => {
            const rows = parseInt(document.getElementById('rowsInput').value);
            const cols = parseInt(document.getElementById('colsInput').value);
            if (rows > 0 && cols > 0) {
                createGrid(rows, cols);
            }
        });

        // Инициализация с дефолтными значениями
        createGrid(10, 10);
    </script>
</body>
</html>
