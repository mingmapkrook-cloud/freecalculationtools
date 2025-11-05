<style>
    .age-calculator {
  background: #fff;
  border-radius: 16px;
  transition: all 0.3s ease;
}

.age-calculator:hover {
  transform: translateY(-3px);
}

.age-btn {
  background-color: #086ad838;
  color: #086AD8;
  border: 2px solid #086AD8;
  font-weight: 600;
  border-radius: 10px;
  transition: all 0.3s ease;
}

.age-btn:hover {
  background-color: #086ad859;
  color: #fff;
}

#ageResult {
  min-height: 40px;
  line-height: 1.6;
}

</style>

<script>
    document.getElementById("calculateAge").addEventListener("click", function() {
  const birthDate = document.getElementById("birthDate").value;
  const result = document.getElementById("ageResult");

  if (!birthDate) {
    result.textContent = "Please select your date of birth.";
    result.style.color = "red";
    return;
  }

  const today = new Date();
  const birth = new Date(birthDate);

  let years = today.getFullYear() - birth.getFullYear();
  let months = today.getMonth() - birth.getMonth();
  let days = today.getDate() - birth.getDate();

  if (days < 0) {
    months--;
    const prevMonth = new Date(today.getFullYear(), today.getMonth(), 0).getDate();
    days += prevMonth;
  }
  if (months < 0) {
    years--;
    months += 12;
  }

  result.style.color = "#086AD8";
  result.innerHTML = `You are <strong>${years}</strong> years, <strong>${months}</strong> months, and <strong>${days}</strong> days old.`;
});
</script>