let violations = 0;

document.addEventListener("visibilitychange", () => {
    if (document.hidden) {
        violations++;
        document.body.style.filter = "blur(10px)";
        
        if (violations >= 3) {
            alert("CRITICAL: 3rd Violation. Exam Terminated.");
            document.getElementById("examForm").submit();
        } else {
            alert("Warning: Tab switching detected! Violation " + violations + "/3");
        }
    } else {
        document.body.style.filter = "none";
    }
});