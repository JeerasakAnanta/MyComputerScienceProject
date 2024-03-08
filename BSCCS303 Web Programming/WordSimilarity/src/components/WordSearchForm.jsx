import { useState } from "react";
import Button from "@mui/material/Button";
import TextField from "@mui/material/TextField";
import Box from "@mui/material/Box";
import MenuItem from "@mui/material/MenuItem";

import Container from "@mui/material/Container";

import {
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Paper,
} from "@mui/material";

import axios from "axios";

const WordSearchForm = () => {
  const [word, setWord] = useState("");
  const [numWords, setNumWords] = useState(5);
  const [model] = useState("thwiki");
  const [apiResponse, setApiResponse] = useState(null);

  const models = [
    {
      value: "thwiki",
      label: "Thwiki",
    },
    {
      value: "twitter ",
      label: "Twitter",
    },
  ];
  const handleSubmit = async (e) => {
    e.preventDefault();

    try {
      const response = await axios.get(
        "https://api.aiforthai.in.th/thaiwordsim",
        {
          headers: {
            Apikey: "ug0JJs3Q5spfelgPaBjcxXpbPH4gxJdL",
            "Content-Type": "application/x-www-form-urlencoded",
          },
          params: {
            word: word,
            numword: numWords,
            model: model,
          },
        }
      );

      setApiResponse(response.data);
    } catch (error) {
      console.error("Error:", error.message);
    }
  };

  return (
    <Container>
      <Box component="section" sx={{ p: 2, border: "1px dashed " }}>
        <h1>ค้นหาคำคล้าย</h1>
        <form onSubmit={handleSubmit}>
          <Box
            component="form"
            sx={{
              "& .MuiTextField-root": { m: 1, width: "25ch" },
            }}
            noValidate
            autoComplete="off"
          >
            <label>
              <TextField
                id="outlined-basic"
                label="คำที่ต้องการ"
                variant="outlined"
                type="text"
                required={true}
                value={word}
                onChange={(e) => setWord(e.target.value)}
              />
            </label>
            <br />
            <label>
              <TextField
                id="outlined-basic2"
                label="จำนวนคำที่ต้องการ"
                variant="outlined"
                type="number"
                value={numWords}
                onChange={(e) => setNumWords(e.target.value)}
              />
            </label>
            <br />

            <TextField
              id="outlined-select-currency"
              select
              label="เลือก model"
              defaultValue="thwiki"
              helperText="กรุณาเลือก model"
            >
              {models.map((option) => (
                <MenuItem key={option.value} value={option.value}>
                  {option.label}
                </MenuItem>
              ))}
            </TextField>
          </Box>

          <Button variant="contained" type="submit">
            ค้นหา{" "}
          </Button>
        </form>
      </Box>

      {apiResponse && (
        <div>
          <h2>ผลลัพธ์ที่ได้</h2>
          <TableContainer component={Paper}>
            <Table>
              <TableHead>
                <TableRow>
                  <TableCell>
                    <strong>คำ</strong>
                  </TableCell>
                  <TableCell align="right">
                    <strong>ความคล้าย (%)</strong>
                  </TableCell>
                </TableRow>
              </TableHead>
              <TableBody>
                {apiResponse.words.map((wordInfo, index) => (
                  <TableRow key={index}>
                    <TableCell>{wordInfo.word}</TableCell>
                    <TableCell align="right">
                      {(wordInfo.score * 100).toFixed(2)}%
                    </TableCell>
                  </TableRow>
                ))}
              </TableBody>
            </Table>
          </TableContainer>
        </div>
      )}
    </Container>
  );
};

export default WordSearchForm;
