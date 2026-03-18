let form = document.getElementById("userform");|


form.addEventListener("submit", function (e) {
  e.preventDefault();

  //pangkuha sa mga data na nasa form
  const getData = new FormData(form);

  //   const rawData = Object.fromEntries(getData.entries());

  //   const jsonData = JSON.stringify(rawData);

  fetch("process.php", {
    method: "post",
    body: getData,
  })
    .then(function (response) {
      return response.text();
    })
    .then(function (text) {
      console.log(text);

      form.reset(); ///pang reset ng input fields
    })
    .catch(function (error) {
      console.log(error);
    });

  //   console.log("ito yung nakuhang JSON");
  //   console.log(jsonData);
});
