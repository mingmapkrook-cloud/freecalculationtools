<script>
$(function() {
  const $screen = $("#calc-screen");
  const $history = $("#calc-history");
  let expression = "";
  let lastAnswer = "";

  function updateDisplay() {
    $history.text(expression);
  }

  $("button").on("click", function() {
    const val = $(this).text();

    if ($(this).hasClass("ac")) {
      expression = "";
      $screen.val("");
      $history.text("");
    } 
    else if ($(this).hasClass("back")) {
      expression = expression.slice(0, -1);
      updateDisplay();
    } 
    else if ($(this).hasClass("equal")) {
      try {
        const result = eval(
          expression
            .replace(/×/g, "*")
            .replace(/÷/g, "/")
            .replace(/–/g, "-")
            .replace(/π/g, Math.PI)
            .replace(/e/g, Math.E)
        );
        lastAnswer = result;
        $screen.val(result);
        $history.text(expression + " =");
        expression = result.toString();
      } catch {
        $screen.val("Error");
      }
    } 
    else if (val === "Ans") {
      expression += lastAnswer;
      updateDisplay();
    }
    else {
      expression += val;
      updateDisplay();
    }
  });

  // Keyboard input
  $(document).on("keydown", function(e) {
    if (/[0-9+\-*/().]/.test(e.key)) {
      expression += e.key;
      updateDisplay();
    } else if (e.key === "Enter") {
      $(".equal").click();
    } else if (e.key === "Backspace") {
      $(".back").click();
    } else if (e.key.toLowerCase() === "c") {
      $(".ac").click();
    }
  });
});
</script>
<style>
.scientific-calculator {
  background: white;
  border-radius: 15px;
  padding: 20px;
  max-width: 720px;
  margin: auto;
  box-shadow: 0 0 20px rgba(8, 106, 216, 0.3);
  font-family: 'Poppins', sans-serif;
}

.calc-display {
  margin-bottom: 20px;
  background: #f4f8ff;
  border-radius: 10px;
  padding: 10px 15px;
  box-shadow: inset 0 0 6px rgba(8, 106, 216, 0.2);
  text-align: right;
}

#calc-history {
  font-size: 16px;
  color: #888;
  min-height: 25px;
  text-align: right;
  overflow: hidden;
}

#calc-screen {
  width: 100%;
  height: 50px;
  font-size: 26px;
  border: none;
  background: transparent;
  color: #086AD8;
  text-align: right;
  outline: none;
}

.calc-body {
  display: flex;
  justify-content: space-between;
  gap: 15px;
}

.calc-left,
.calc-right {
  display: grid;
  gap: 10px;
}

.calc-left {
  grid-template-columns: repeat(5, 1fr);
  width: 55%;
}

.calc-right {
  grid-template-columns: repeat(5, 1fr);
  width: 40%;
}

button {
  height: 50px;
  border: none;
  border-radius: 10px;
  font-size: 16px;
  font-weight: 500;
  cursor: pointer;
  background: #086ad838;
  color: black;
  transition: all 0.2s ease;
}

button:hover {
  background: #086ad859;
}

button.ac {
  background: #ff4d4d;
}

button.ac:hover {
  background: #d93c3c;
}

button.equal {
  background: #0ac65c;
}

button.equal:hover {
  background: #0ab352;
}

button.back {
  background: #f0ad4e;
  color: white;
}

button.back:hover {
  background: #e69a32;
}

/* 📱 Responsive Design */
@media (max-width: 992px) {
  .calc-body {
    flex-direction: column;
  }
  .calc-left, .calc-right {
    width: 100%;
    grid-template-columns: repeat(5, 1fr);
  }
}

@media (max-width: 600px) {
  .scientific-calculator {
    padding: 15px;
    max-width: 100%;
  }

  #calc-screen {
    font-size: 22px;
    height: 45px;
  }

  #calc-history {
    font-size: 14px;
  }

  button {
    height: 45px;
    font-size: 14px;
  }

  .calc-left,
  .calc-right {
    grid-template-columns: repeat(4, 1fr);
  }
}

@media (max-width: 400px) {
  .calc-left,
  .calc-right {
    grid-template-columns: repeat(5, 1fr);
  }

  button {
    height: 40px;
    font-size: 13px;
  }
}
</style>