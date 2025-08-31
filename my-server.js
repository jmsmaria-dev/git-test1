var http = require('http');
http.createServer(function(req, res) {
    res.write('Hello world from NodeJS!    :3.Local -Ongoing executable, by Maria James');
    res.end();
}).listen(3001, function() {
    console.log("Server running at port 3001");
});