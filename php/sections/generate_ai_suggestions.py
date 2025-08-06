import openai
import json

# Set your OpenAI API key
openai.api_key = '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'

def generate_suggestions():
    prompt = """
    Suggest new ideas for the following categories:

    1. Project Ideas related to Artificial Intelligence (AI) and Machine Learning (ML)
    2. Internship Opportunities in Software Development and AI
    3. New Tools and Technologies emerging in AI and Software Development

    Provide 3 unique suggestions for each category with brief descriptions. Each time, the suggestions should be different from previous responses.

    Format your response like:
    1. Project Ideas:
       - Idea 1: Description
       - Idea 2: Description
       - Idea 3: Description

    2. Internship Opportunities:
       - Opportunity 1: Description
       - Opportunity 2: Description
       - Opportunity 3: Description

    3. New Tools and Technologies:
       - Tool 1: Description
       - Tool 2: Description
       - Tool 3: Description
    """

    # Send the prompt to OpenAI API
    response = openai.Completion.create(
        model="text-davinci-003",  # You can use other models if needed
        prompt=prompt,
        max_tokens=500,  # Set the maximum length of the response
        temperature=0.7  # Control the randomness of the response (between 0 and 1)
    )

    # Extract and return the generated text from the response
    return response.choices[0].text.strip()

def main():
    suggestions = generate_suggestions()

    # Print the suggestions in a structured format
    print(json.dumps(suggestions, indent=4))

if __name__ == "__main__":
    main()
