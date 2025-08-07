% chatbot.pl

:- initialization(main).

main :-
    write('Hello! I am your Smart meter chatbot. Type "exit." to quit.'), nl,
    chat_loop.

chat_loop :-
    write('You: '),
    read(Input),
    respond(Input),
    (Input == exit -> write('Goodbye!'), nl ; chat_loop).

respond(hello) :-
    write('Chatbot: Hello there!'), nl.
respond(how_are_you) :-
    write('Chatbot: I am just a bunch of code, but I am functioning as expected!'), nl.
respond(exit) :-
    true.
respond(_) :-
    write('Chatbot: I am not sure how to respond to that.'), nl.
