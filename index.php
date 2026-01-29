<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Sederhana</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .calculator {
            width: 300px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f5f5f5;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .calculator input[type="text"] {
            width: 100%;
            font-size: 24px;
            padding: 10px;
            margin-bottom: 10px;
            border: none;
            border-radius: 5px;
        }
        .calculator button {
            width: 48px;
            height: 48px;
            font-size: 18px;
            margin-right: 5px;
            margin-bottom: 5px;
            border: none;
            border-radius: 5px;
            background-color: #0212ef;
            color: #fff;
            cursor: pointer;
        }
        .calculator button:hover {
            background-color: #0901e6;
        }
    </style>
</head>
<body>
    <div class="calculator">
         nama : kalkulator adril
        <input type="text" id="display" readonly>
        <button onclick="appendToDisplay('0')">0</button>
        <button onclick="appendToDisplay('1')">1</button>
        <button onclick="appendToDisplay('2')">2</button>
        <button onclick="appendToDisplay('3')">3</button>
        <button onclick="appendToDisplay('4')">4</button>
        <button onclick="appendToDisplay('5')">5</button>
        <button onclick="appendToDisplay('6')">6</button>
        <button onclick="appendToDisplay('7')">7</button>
        <button onclick="appendToDisplay('8')">8</button>
        <button onclick="appendToDisplay('9')">9</button>
        <button onclick="appendToDisplay('10')">10</button>
        <button onclick="appendToDisplay('11')">11</button>
        <button onclick="appendToDisplay('12')">12</button>
        <button onclick="appendToDisplay('13')">13</button>
        <button onclick="appendToDisplay('14')">14</button>
        <button onclick="appendToDisplay('15')">15</button>
        <button onclick="appendToDisplay('16')">16</button>
        <button onclick="appendToDisplay('17')">17</button>
        <button onclick="appendToDisplay('18')">18</button>
        <button onclick="appendToDisplay('19')">19</button>
        <button onclick="appendToDisplay('20')">20</button>
        <button onclick="appendToDisplay('21')">21</button>
        <button onclick="appendToDisplay('22')">22</button>
        <button onclick="appendToDisplay('+')">+</button>
        <button onclick="appendToDisplay('*')">*</button>
        <button onclick="appendToDisplay('-')">-</button>
        <button onclick="appendToDisplay('/')">/</button>
        <button onclick="calculateResult()">=</button>
        <button onclick="clearDisplay()">AC</button>
        <button onclick="deletelast()">C</button>
    </div>
    <script>
        function appendToDisplay(value) {
            document.getElementById('display').value += value;
        }
        function clearDisplay() {
            document.getElementById('display').value = '';
        }
        function deletelast() {
            document.getElementById('display').value = display.value.slice(0, -1);
        }
        function calculateResult() {
            try {
                const result = eval(document.getElementById('display').value);
                document.getElementById('display').value = result;
            } catch (error) {
                document.getElementById('display').value = 'Error';
            }
        }
    </script>
</body>
</html>